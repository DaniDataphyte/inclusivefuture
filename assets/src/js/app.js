import Alpine from 'alpinejs';
import AOS from 'aos';
import '../css/app.css';
import './modules/navigation.js';

const setupResourceFilters = () => {
  const root = document.querySelector('[data-resource-filters]');

  if (!root) {
    return;
  }

  const tabs = Array.from(root.querySelectorAll('[data-resource-tab]'));
  const cards = Array.from(document.querySelectorAll('[data-resource-card]'));

  const updateView = (filter) => {
    tabs.forEach((tab) => {
      const isActive = tab.dataset.filter === filter;
      tab.classList.toggle('is-active', isActive);
      tab.classList.toggle('on', isActive);
      tab.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });

    cards.forEach((card) => {
      const matches = filter === 'all' || card.dataset.category === filter;
      card.hidden = !matches;
    });
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => updateView(tab.dataset.filter || 'all'));
  });

  const initialActiveTab = tabs.find(
    (tab) => tab.classList.contains('is-active') || tab.classList.contains('on') || tab.getAttribute('aria-pressed') === 'true',
  );

  updateView(initialActiveTab?.dataset.filter || 'all');
};

window.Alpine = Alpine;
Alpine.start();

AOS.init({
  duration: 700,
  once: true,
  easing: 'ease-out-cubic',
  offset: 20,
});

setupResourceFilters();
