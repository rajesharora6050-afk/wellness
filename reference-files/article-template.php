
<?php 
/**
 * Wellspring Wellness - Injury Article Template
 * Set variables below before including the header.
 */

$articleTitle = "Article Title Goes Here";
$lastUpdated = "October 20, 2024";
$readTime = "5 min read";
$categoryPath = "Injury Library / Category Name";

include('../includes/header.php'); 
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Main Content Area -->
        <div class="lg:col-span-2">
            <article class="bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-slate-200">
                <!-- Dynamic Breadcrumb -->
                <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">
                    <a href="/" class="hover:text-[#009688]">Home</a> 
                    <i class="fas fa-chevron-right text-[8px]"></i> 
                    <span>Library</span> 
                    <i class="fas fa-chevron-right text-[8px]"></i> 
                    <span class="text-[#009688]"><?php echo $articleTitle; ?></span>
                </nav>
                
                <h1 class="article-title text-4xl md:text-5xl font-bold mb-4"><?php echo $articleTitle; ?></h1>
                
                <div class="article-meta flex gap-6 text-sm text-slate-500 mb-8 border-t border-slate-100 pt-6">
                    <span><i class="far fa-clock text-[#009688] mr-2"></i> <?php echo $readTime; ?></span>
                    <span><i class="far fa-calendar-check text-[#009688] mr-2"></i> Updated: <?php echo $lastUpdated; ?></span>
                </div>

                <!-- Article Body -->
                <div class="prose prose-teal max-w-none prose-headings:font-serif prose-h2:text-[#004d40]">
                    <h2>Overview</h2>
                    <p>Enter your primary description here. Remember to replace all mentions of old clinics with <strong>Wellspring Wellness</strong>.</p>
                    
                    <h2>Key Symptoms</h2>
                    <ul>
                        <li>Symptom 1 description goes here.</li>
                        <li>Symptom 2 description goes here.</li>
                        <li>Symptom 3 description goes here.</li>
                    </ul>

                    <h2>Treatment & Rehabilitation</h2>
                    <p>Explain how physiotherapy and wellness services help with this specific condition.</p>
                    
                    <h3>Our Approach at Wellspring Wellness</h3>
                    <p>Detail the unique value proposition of Wellspring Wellness clinical care.</p>
                </div>

                <!-- Call to Action Footer -->
                <div class="mt-16 bg-[#004d40] rounded-xl p-8 text-white flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="max-w-md">
                        <h3 class="text-2xl font-serif font-bold mb-2">Speak to a Professional</h3>
                        <p class="text-teal-100">Schedule your assessment at Wellspring Wellness today.</p>
                    </div>
                    <button class="bg-[#009688] hover:bg-teal-500 text-white px-8 py-3 rounded-full font-bold transition shadow-lg">
                        Book Appointment
                    </button>
                </div>
            </article>
        </div>

        <!-- Right Hand Sidebar -->
        <div class="lg:col-span-1">
            <?php include('../includes/sidebar.php'); ?>
        </div>
    </div>
</main>

<?php include('../includes/footer.php'); ?>
