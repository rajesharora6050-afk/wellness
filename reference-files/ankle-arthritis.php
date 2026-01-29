
<?php 
// Sample PHP Article Structure
include('../includes/header.php'); 
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Content Area -->
        <div class="lg:col-span-2">
            <article class="bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-slate-200">
                <nav class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">
                    <a href="/">Home</a> / <span>Library</span> / <span class="text-[#009688]">Ankle Arthritis</span>
                </nav>
                
                <h1 class="article-title text-4xl font-bold mb-4">Ankle Arthritis</h1>
                
                <div class="article-meta">
                    <span><i class="far fa-clock"></i> 6 min read</span>
                    <span><i class="far fa-calendar"></i> Updated: June 15, 2024</span>
                </div>

                <div class="prose prose-teal max-w-none">
                    <h2>Understanding Ankle Arthritis</h2>
                    <p>Ankle arthritis involves the loss of cartilage in the joint where the foot meets the leg. At <strong>Wellspring Wellness</strong>, we use advanced techniques to restore your mobility.</p>
                    
                    <h3>Common Symptoms</h3>
                    <ul>
                        <li>Persistent swelling in the ankle joint.</li>
                        <li>Pain that worsens during or after exercise.</li>
                        <li>Difficulty walking on uneven surfaces.</li>
                    </ul>

                    <p>Contact Wellspring Wellness today to schedule your assessment.</p>
                </div>
            </article>
        </div>

        <!-- Sidebar Area -->
        <div class="lg:col-span-1">
            <?php include('../includes/sidebar.php'); ?>
        </div>
    </div>
</main>

<?php include('../includes/footer.php'); ?>
