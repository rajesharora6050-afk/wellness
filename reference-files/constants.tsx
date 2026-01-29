
import { LibraryData } from './types';

export const BRAND_COLORS = {
  primary: '#009688', // Wellspring Teal
  secondary: '#004d40', // Deep Green
  accent: '#fde047',
  bg: '#f8fafc'
};

export const LIBRARY_DATA: LibraryData = {
  sections: [
    {
      id: 'injuries-conditions',
      name: 'Injuries & Conditions',
      categories: [
        {
          id: 'ankle',
          name: 'Ankle',
          articles: [
            {
              id: 'ankle-arthritis',
              title: 'Ankle Arthritis',
              updatedDate: 'June 15, 2024',
              readTime: '6 min read',
              content: `
                <h2>Comprehensive Guide to Ankle Arthritis</h2>
                <p>Ankle arthritis is a clinical condition characterized by the progressive degradation of the articular cartilage within the ankle joint complex. At <strong>Wellspring Wellness</strong>, we prioritize evidence-based rehabilitation to manage the chronic nature of this condition and improve functional outcomes.</p>
                
                <h3>Primary Symptoms</h3>
                <p>Patients typically present with a cluster of symptoms that may vary in intensity based on activity levels:</p>
                <ul>
                  <li><strong>Joint Crepitus:</strong> A perceptible grinding sensation during dorsiflexion or plantarflexion.</li>
                  <li><strong>Mechanical Pain:</strong> Discomfort that exacerbates with weight-bearing activities.</li>
                  <li><strong>Synovitis:</strong> Localized swelling and warmth indicating active inflammation.</li>
                  <li><strong>Morning Stiffness:</strong> Joint rigidity that often takes 30-60 minutes to resolve upon waking.</li>
                </ul>

                <h3>Clinical Management at Wellspring Wellness</h3>
                <p>Our therapeutic approach is multi-modal, focusing on joint protection and muscular stabilization.</p>
                
                <h4>1. Biomechanical Correction</h4>
                <p>Utilizing gait analysis, our clinicians identify compensatory patterns. We may prescribe custom foot orthotics to optimize load distribution across the talocrural joint.</p>

                <h4>2. Manual Therapy</h4>
                <p>Techniques such as joint mobilizations (Grade I-IV) are employed to improve capsular extensibility and modulate pain through neurophysiological pathways.</p>

                <h4>3. Therapeutic Exercise</h4>
                <p>A structured program focusing on the kinetic chain, ensuring the hip and knee are providing adequate power to offload the ankle during locomotion.</p>

                <p>If you are struggling with chronic ankle pain, contact the specialists at <strong>Wellspring Wellness</strong> for a thorough diagnostic assessment.</p>
              `
            },
            {
              id: 'ankle-sprain',
              title: 'Ankle Sprains',
              updatedDate: 'May 10, 2024',
              readTime: '4 min read',
              content: '<h2>Ankle Sprain Management</h2><p>Our approach focus on progressive load bearing and proprioceptive training at Wellspring Wellness.</p>'
            }
          ]
        },
        { id: 'arthritis', name: 'Arthritis', articles: [] },
        { id: 'back-neck', name: 'Upper Back and Neck', articles: [] },
        { id: 'mid-back', name: 'Mid Back', articles: [] },
        { id: 'lower-back', name: 'Lower Back', articles: [] },
        { id: 'trauma', name: 'Cumulative Trauma', articles: [] },
        { id: 'elbow', name: 'Elbow', articles: [] },
        { id: 'fibromyalgia', name: 'Fibromyalgia', articles: [] },
        { id: 'foot', name: 'Foot', articles: [] },
        { id: 'hamstring', name: 'Hamstring', articles: [] },
        { id: 'hand', name: 'Hand', articles: [] },
        { id: 'head', name: 'Head', articles: [] },
        { id: 'hip', name: 'Hip', articles: [] },
        { id: 'knee', name: 'Knee', articles: [] },
        { id: 'muscle', name: 'Muscle Injury', articles: [] },
        { id: 'osteoporosis', name: 'Osteoporosis', articles: [] },
        { id: 'pediatric', name: 'Pediatric', articles: [] },
        { id: 'shoulder', name: 'Shoulder', articles: [] },
        { id: 'tendonitis', name: 'Tendonitis', articles: [] },
        { id: 'wrist', name: 'Wrist', articles: [] }
      ]
    },
    {
      id: 'sports',
      name: 'Sports Activities',
      categories: [
        { id: 'running', name: 'Running', articles: [] },
        { id: 'golf', name: 'Golf', articles: [] }
      ]
    },
    {
      id: 'lifestyle',
      name: 'Lifestyle Activities',
      categories: []
    }
  ]
};
