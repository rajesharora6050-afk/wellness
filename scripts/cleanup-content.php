<?php
/**
 * NP Body Extraction Cleanup
 *
 * For each migrated article HTML file, locate the FIRST element with class "np_body",
 * extract only its innerHTML, sanitize to preserve headings, paragraphs, lists and images,
 * normalize image src to /assets/img/<filename>, wrap result in <article class="ws-article">...
 * If .np_body is not found, log and skip the file.
 */

set_time_limit(0);

const CONTENT_DIR = 'C:\\xampp\\htdocs\\wellspring-library\\content-source';
$files = glob(CONTENT_DIR . '\\*.html');
$total = count($files);

echo "\nNP_BODY Targeted Cleanup\n";
echo "Processing $total files in " . CONTENT_DIR . "\n\n";

$skipLog = __DIR__ . '/cleanup-skip.log';
@unlink($skipLog);

$stats = ['cleaned' => 0, 'skipped' => 0, 'errors' => 0];

function normalize_img_src($src) {
    // extract basename from URL/path, ignore query
    if (!$src) return '';
    $parts = parse_url($src);
    $path = isset($parts['path']) ? $parts['path'] : $src;
    $basename = basename($path);
    // sanitize basename
    $basename = preg_replace('/[^A-Za-z0-9._-]/', '', $basename);
    return '/assets/img/' . $basename;
}

function append_allowed_nodes($sourceNode, $destParent, $docDest) {
    $allowed = ['h1','h2','h3','h4','h5','h6','p','ul','ol','li','img','strong','em','b','i','br','a'];

    foreach ($sourceNode->childNodes as $child) {
        if ($child->nodeType === XML_TEXT_NODE) {
            $text = $child->wholeText;
            if (trim($text) !== '') {
                $destParent->appendChild($docDest->createTextNode($text));
            }
            continue;
        }
        if ($child->nodeType !== XML_ELEMENT_NODE) {
            continue;
        }

        $tag = strtolower($child->nodeName);
        if (in_array($tag, $allowed, true)) {
            $newElem = $docDest->createElement($tag);

            // copy safe attributes
            if ($child->hasAttributes()) {
                foreach ($child->attributes as $attr) {
                    $aname = strtolower($attr->nodeName);
                    $aval = $attr->nodeValue;
                    if ($tag === 'img' && $aname === 'src') {
                        $newElem->setAttribute('src', normalize_img_src($aval));
                    } elseif ($tag === 'img' && $aname === 'alt') {
                        $newElem->setAttribute('alt', $aval);
                    } elseif ($tag === 'a' && ($aname === 'href' || $aname === 'title')) {
                        $newElem->setAttribute($aname, $aval);
                    } elseif (in_array($aname, ['class','id','title'], true)) {
                        $newElem->setAttribute($aname, $aval);
                    }
                }
            }

            // recurse children (img typically has no children)
            append_allowed_nodes($child, $newElem, $docDest);
            $destParent->appendChild($newElem);
        } else {
            // unwrap: append allowed descendants of this node directly to destParent
            append_allowed_nodes($child, $destParent, $docDest);
        }
    }
}

foreach ($files as $i => $filepath) {
    if (($i + 1) % 200 === 0) {
        echo "Processed: " . ($i + 1) . " / $total\n";
        flush();
    }

    try {
        $raw = file_get_contents($filepath);
        if ($raw === false) { $stats['errors']++; continue; }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        // ensure UTF-8 handling
        $loaded = $dom->loadHTML(mb_convert_encoding($raw, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        if (!$loaded) {
            file_put_contents($skipLog, "$filepath -- parse failed\n", FILE_APPEND | LOCK_EX);
            $stats['skipped']++;
            continue;
        }

        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' np_body ')]");

        if (!$nodes || $nodes->length === 0) {
            file_put_contents($skipLog, "$filepath -- .np_body not found\n", FILE_APPEND | LOCK_EX);
            $stats['skipped']++;
            continue;
        }

        $np = $nodes->item(0);
        // prepare output document
        $outDoc = new DOMDocument();
        $container = $outDoc->createElement('div');

        append_allowed_nodes($np, $container, $outDoc);

        // if container is effectively empty, skip
        $textOnly = trim($container->textContent);
        if (strlen($textOnly) < 20 && $container->getElementsByTagName('img')->length === 0) {
            file_put_contents($skipLog, "$filepath -- extracted content too small\n", FILE_APPEND | LOCK_EX);
            $stats['skipped']++;
            continue;
        }

        // build innerHTML from container
        $inner = '';
        foreach ($container->childNodes as $child) {
            $inner .= $outDoc->saveHTML($child);
        }

        $final = '<article class="ws-article">' . "\n" . $inner . "\n" . '</article>';
        file_put_contents($filepath, $final, LOCK_EX);
        $stats['cleaned']++;

    } catch (Throwable $t) {
        file_put_contents($skipLog, "$filepath -- exception: " . $t->getMessage() . "\n", FILE_APPEND | LOCK_EX);
        $stats['errors']++;
        continue;
    }
}

echo "\nDone. Cleaned: " . $stats['cleaned'] . ", Skipped: " . $stats['skipped'] . ", Errors: " . $stats['errors'] . "\n";
if (file_exists($skipLog)) echo "See: " . $skipLog . " for skipped files.\n";
