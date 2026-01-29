
import React from 'react';

const Header: React.FC = () => {
  return (
    <header className="bg-white border-b border-slate-200 sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-20">
          <div className="flex items-center gap-3">
            <div className="w-12 h-12 bg-teal-600 rounded-full flex items-center justify-center text-white text-2xl">
              <i className="fas fa-leaf"></i>
            </div>
            <div>
              <span className="text-2xl font-bold tracking-tight text-teal-900 block leading-none">WELLSPRING</span>
              <span className="text-sm font-medium text-teal-600 tracking-widest uppercase">Wellness</span>
            </div>
          </div>
          
          <nav className="hidden md:flex space-x-8">
            <a href="#" className="text-slate-600 hover:text-teal-600 font-medium transition">Home</a>
            <a href="#" className="text-slate-600 hover:text-teal-600 font-medium transition">Services</a>
            <a href="#" className="text-teal-600 font-bold border-b-2 border-teal-600">Injury Library</a>
            <a href="#" className="text-slate-600 hover:text-teal-600 font-medium transition">Our Team</a>
            <a href="#" className="text-slate-600 hover:text-teal-600 font-medium transition">Contact</a>
          </nav>

          <button className="bg-teal-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-teal-700 transition shadow-md">
            Book Appointment
          </button>
        </div>
      </div>
    </header>
  );
};

export default Header;
