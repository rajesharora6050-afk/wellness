
import React from 'react';

const Footer: React.FC = () => {
  return (
    <footer className="bg-teal-900 text-slate-100 py-12">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-12">
          <div className="col-span-1 md:col-span-2">
            <div className="flex items-center gap-3 mb-6">
              <div className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-teal-400 text-xl border border-teal-700">
                <i className="fas fa-leaf"></i>
              </div>
              <span className="text-2xl font-bold tracking-tight text-white">WELLSPRING WELLNESS</span>
            </div>
            <p className="text-teal-100/70 max-w-md mb-6">
              Providing holistic, patient-centered rehabilitation and wellness services to help you achieve your physical potential. 
              Our "Injury & Conditions Library" is designed to empower patients with professional medical knowledge.
            </p>
            <div className="flex space-x-4">
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-teal-600 transition border border-white/10">
                <i className="fab fa-facebook-f"></i>
              </a>
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-teal-600 transition border border-white/10">
                <i className="fab fa-instagram"></i>
              </a>
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-teal-600 transition border border-white/10">
                <i className="fab fa-linkedin-in"></i>
              </a>
            </div>
          </div>

          <div>
            <h4 className="text-lg font-bold mb-6 text-white uppercase tracking-wider">Quick Links</h4>
            <ul className="space-y-4 text-teal-100/70">
              <li><a href="#" className="hover:text-teal-400 transition">About Us</a></li>
              <li><a href="#" className="hover:text-teal-400 transition">Our Services</a></li>
              <li><a href="#" className="hover:text-teal-400 transition">Health Plans</a></li>
              <li><a href="#" className="hover:text-teal-400 transition">Patient Portal</a></li>
              <li><a href="#" className="hover:text-teal-400 transition">Privacy Policy</a></li>
            </ul>
          </div>

          <div>
            <h4 className="text-lg font-bold mb-6 text-white uppercase tracking-wider">Contact Info</h4>
            <ul className="space-y-4 text-teal-100/70">
              <li className="flex items-start gap-3">
                <i className="fas fa-map-marker-alt mt-1 text-teal-400"></i>
                <span>123 Wellness Blvd,<br />Healthville, ON L2R 4T5</span>
              </li>
              <li className="flex items-center gap-3">
                <i className="fas fa-phone text-teal-400"></i>
                <span>(555) 012-3456</span>
              </li>
              <li className="flex items-center gap-3">
                <i className="fas fa-envelope text-teal-400"></i>
                <span>info@wellspringwellness.ca</span>
              </li>
            </ul>
          </div>
        </div>
        <div className="mt-12 pt-8 border-t border-white/10 text-center text-teal-100/40 text-sm">
          © {new Date().getFullYear()} Wellspring Wellness. All rights reserved. Professional medical information provided for educational purposes.
        </div>
      </div>
    </footer>
  );
};

export default Footer;
