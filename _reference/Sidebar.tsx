
import React, { useState } from 'react';
import { LIBRARY_DATA } from '../constants';

interface SidebarProps {
  activeArticleId: string;
  onSelectArticle: (articleId: string) => void;
}

const Sidebar: React.FC<SidebarProps> = ({ activeArticleId, onSelectArticle }) => {
  const [expandedSections, setExpandedSections] = useState<string[]>(['injuries-conditions']);
  const [expandedCategories, setExpandedCategories] = useState<string[]>(['ankle']);

  const toggleSection = (id: string) => {
    setExpandedSections(prev => prev.includes(id) ? prev.filter(x => x !== id) : [...prev, id]);
  };

  const toggleCategory = (id: string) => {
    setExpandedCategories(prev => prev.includes(id) ? prev.filter(x => x !== id) : [...prev, id]);
  };

  return (
    <aside className="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm flex flex-col">
      <div className="p-5 border-b border-slate-200 bg-[#004d40] text-white">
        <h3 className="text-lg font-bold flex items-center gap-2">
          <i className="fas fa-book-medical"></i>
          Library Directory
        </h3>
      </div>
      
      <nav className="flex-grow overflow-y-auto max-h-[70vh]">
        {LIBRARY_DATA.sections.map(section => (
          <div key={section.id} className="border-b border-slate-100 last:border-0">
            <button
              onClick={() => toggleSection(section.id)}
              className="w-full px-5 py-3 flex items-center justify-between text-left bg-slate-50 hover:bg-slate-100 transition"
            >
              <span className="font-bold text-slate-800 text-sm uppercase tracking-wider">{section.name}</span>
              <i className={`fas fa-caret-down text-slate-400 transition-transform ${expandedSections.includes(section.id) ? '' : '-rotate-90'}`}></i>
            </button>
            
            {expandedSections.includes(section.id) && (
              <div className="bg-white">
                {section.categories.length > 0 ? (
                  section.categories.map(cat => (
                    <div key={cat.id}>
                      <button
                        onClick={() => toggleCategory(cat.id)}
                        className="w-full px-8 py-2.5 flex items-center justify-between text-left hover:text-[#009688] transition text-sm font-semibold text-slate-700"
                      >
                        {cat.name}
                        <i className={`fas fa-plus text-[10px] ${expandedCategories.includes(cat.id) ? 'rotate-45' : ''}`}></i>
                      </button>
                      
                      {expandedCategories.includes(cat.id) && (
                        <ul className="bg-slate-50 py-1">
                          {cat.articles.map(art => (
                            <li key={art.id}>
                              <button
                                onClick={() => onSelectArticle(art.id)}
                                className={`w-full text-left px-12 py-2 text-xs transition border-l-4 ${
                                  activeArticleId === art.id
                                    ? 'text-[#009688] font-bold border-[#009688] bg-[#009688]/5'
                                    : 'text-slate-500 hover:text-[#009688] border-transparent'
                                }`}
                              >
                                {art.title}
                              </button>
                            </li>
                          ))}
                        </ul>
                      )}
                    </div>
                  ))
                ) : (
                  <p className="px-8 py-3 text-xs text-slate-400 italic">No entries yet.</p>
                )}
              </div>
            )}
          </div>
        ))}
      </nav>

      <div className="p-6 bg-slate-50 border-t border-slate-200">
        <div className="bg-[#009688] p-5 rounded-lg text-white shadow-md">
          <h4 className="font-bold mb-2">Need Help?</h4>
          <p className="text-xs text-teal-50 mb-4">Unsure about your symptoms? Speak with our clinical specialists.</p>
          <button className="w-full py-2 bg-white text-[#009688] rounded font-bold text-sm hover:bg-teal-50 transition shadow">
            Book an Assessment
          </button>
        </div>
      </div>
    </aside>
  );
};

export default Sidebar;
