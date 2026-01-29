
import React from 'react';
import { Article } from '../types';

interface ArticleViewProps {
  article: Article;
}

const ArticleView: React.FC<ArticleViewProps> = ({ article }) => {
  return (
    <article className="bg-white rounded-2xl p-6 md:p-12 shadow-sm border border-slate-200">
      {/* Breadcrumb */}
      <nav className="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-widest mb-6">
        <a href="#" className="hover:text-[#009688]">Home</a>
        <i className="fas fa-chevron-right text-[8px]"></i>
        <span className="text-slate-500">Library</span>
        <i className="fas fa-chevron-right text-[8px]"></i>
        <span className="text-[#009688]">Article</span>
      </nav>

      <div className="mb-10">
        <h1 className="text-4xl md:text-5xl font-bold text-slate-900 mb-4 leading-tight">
          {article.title}
        </h1>
        <div className="flex flex-wrap items-center gap-6 text-sm text-slate-500 font-medium border-t border-slate-100 pt-6">
          <div className="flex items-center gap-2">
            <i className="far fa-clock text-[#009688]"></i>
            {article.readTime}
          </div>
          <div className="flex items-center gap-2">
            <i className="far fa-calendar-check text-[#009688]"></i>
            Updated: {article.updatedDate}
          </div>
          <div className="flex items-center gap-2">
            <i className="fas fa-user-md text-[#009688]"></i>
            Reviewed by Wellspring Clinical Team
          </div>
        </div>
      </div>

      <div 
        className="prose prose-slate max-w-none prose-teal prose-headings:font-serif prose-h2:text-2xl prose-h2:text-[#004d40] prose-h3:text-xl prose-h3:text-[#009688]"
        dangerouslySetInnerHTML={{ __html: article.content }}
      />

      <div className="mt-16 bg-[#004d40] rounded-xl p-8 text-white flex flex-col md:flex-row items-center justify-between gap-8">
        <div className="max-w-md">
          <h3 className="text-2xl font-serif font-bold mb-2">Speak to a Professional</h3>
          <p className="text-teal-100">Our team at Wellspring Wellness is ready to help you develop a personalized recovery plan.</p>
        </div>
        <div className="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
          <button className="bg-[#009688] hover:bg-teal-500 text-white px-8 py-3 rounded-full font-bold transition shadow-lg text-center">
            Book Appointment
          </button>
          <a href="tel:5550123456" className="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-3 rounded-full font-bold transition text-center">
            (555) 012-3456
          </a>
        </div>
      </div>
    </article>
  );
};

export default ArticleView;
