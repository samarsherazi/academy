import Prism from 'prismjs';
// window.Prism = window.Prism || {};
// Prism.manual = false; // Disable automatic highlighting

import 'prismjs/components/prism-c';
import 'prismjs/components/prism-cpp';
import 'prismjs/components/prism-python';
import 'prismjs/plugins/line-numbers/prism-line-numbers';
import 'prismjs/plugins/toolbar/prism-toolbar';
import 'prismjs/plugins/copy-to-clipboard/prism-copy-to-clipboard';

document.addEventListener('DOMContentLoaded', () => {
  // Highlight all code blocks
  // Prism.highlightAll();

  // Query all elements with class 'loading-skeleton' and add 'hidden' class to them
  document.querySelectorAll('.loading-skeleton').forEach((skeleton) => {
      skeleton.classList.add('hidden');
  });

  // Remove 'hidden' class from elements with class name 'description-md'
  document.querySelectorAll('.description-md').forEach((description) => {
      description.classList.remove('hidden');
  });

  // Remove 'hidden' class from elements with class name 'usage-md'
  document.querySelectorAll('.usage-md').forEach((usage) => {
      usage.classList.remove('hidden');
  });

  // Remove 'invisible' class from elements with class name 'codeSnippet'
  document.querySelectorAll('.codeSnippet').forEach((block) => {
      block.classList.remove('invisible');
  });
});