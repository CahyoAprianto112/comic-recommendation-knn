document.addEventListener('DOMContentLoaded', function() {
  // Smooth scroll ke section trending setelah page load jika ada parameter show_all_trending
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('show_all_trending')) {
      setTimeout(() => {
          document.getElementById('trending-section').scrollIntoView({
              behavior: 'smooth',
              block: 'start'
          });
      }, 100);
  }

  // Smooth scroll ke section populer setelah page load jika ada parameter show_all_populer
  if (urlParams.has('show_all_populer')) {
      setTimeout(() => {
          document.getElementById('populer-section').scrollIntoView({
              behavior: 'smooth',
              block: 'start'
          });
      }, 100);
  }
});