
import React, { useState, useMemo } from 'react';
import Header from './components/Header';
import Footer from './components/Footer';
import Sidebar from './components/Sidebar';
import ArticleView from './components/ArticleView';
import { LIBRARY_DATA } from './constants';

const App: React.FC = () => {
  const [activeArticleId, setActiveArticleId] = useState<string>('ankle-arthritis');

  // Fix: Correctly navigate through sections to find the category and article
  const currentArticle = useMemo(() => {
    for (const section of LIBRARY_DATA.sections) {
      for (const cat of section.categories) {
        const art = cat.articles.find(a => a.id === activeArticleId);
        if (art) return art;
      }
    }
    // Fix: Fallback to the first available article in the library if the ID is not found
    return LIBRARY_DATA.sections[0].categories[0].articles[0];
  }, [activeArticleId]);

  return (
    <div className="min-h-screen flex flex-col font-sans">
      <Header />
      
      {/* Hero / Breadcrumb Section */}
      <section className="bg-teal-900 text-white py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav className="flex mb-4 text-teal-200 text-sm font-medium uppercase tracking-widest">
            <a href="#" className="hover:text-white">Home</a>
            <span className="mx-2">/</span>
            <span className="text-teal-400">Injury & Conditions Library</span>
          </nav>
          <h2 className="text-3xl md:text-4xl font-bold text-white mb-2">Education & Rehabilitation</h2>
          <p className="text-teal-100/70 max-w-2xl text-lg">
            Empowering our patients with expert clinical information on common physical conditions and their treatments at Wellspring Wellness.
          </p>
        </div>
      </section>

      {/* Main Content Area */}
      <main className="flex-grow py-12 md:py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col lg:flex-row gap-12">
            
            {/* Left Column: Content */}
            <div className="lg:w-2/3 order-2 lg:order-1">
              <ArticleView article={currentArticle} />
            </div>

            {/* Right Column: Sidebar */}
            <div className="lg:w-1/3 order-1 lg:order-2">
              <div className="sticky top-28">
                <Sidebar 
                  activeArticleId={activeArticleId} 
                  onSelectArticle={setActiveArticleId} 
                />
                
                {/* Side CTA Card */}
                <div className="mt-8 relative overflow-hidden rounded-2xl bg-teal-800 text-white p-8 shadow-xl">
                  <div className="relative z-10">
                    <h3 className="text-2xl font-bold mb-4 italic">"Recovery starts with a single step."</h3>
                    <p className="text-teal-100/80 mb-6 leading-relaxed">
                      Every injury is unique. Our physiotherapists provide tailored rehabilitation plans designed specifically for your body.
                    </p>
                    <button className="w-full py-3 bg-white text-teal-900 font-bold rounded-full hover:bg-slate-100 transition shadow-lg flex items-center justify-center gap-2">
                      <i className="fas fa-calendar-check"></i>
                      Start Your Journey
                    </button>
                  </div>
                  <div className="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-teal-400/10 rounded-full blur-3xl"></div>
                  <div className="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 bg-teal-600/20 rounded-full blur-2xl"></div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </main>

      <Footer />
    </div>
  );
};

export default App;
