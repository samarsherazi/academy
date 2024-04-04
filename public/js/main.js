// Arrow fading
// document.addEventListener("DOMContentLoaded", function () {
//     const arrowContainer = document.getElementById("arrowContainer");
//     const arrowImage = document.getElementById("arrowImage");
//     const fadeStart = 10;
//     const fadeEnd = 130;   
//     const fadeRange = fadeEnd - fadeStart;

//     window.addEventListener("scroll", function () {
//         const scrollPosition = window.scrollY;

//         if (scrollPosition >= fadeStart) {
//             const opacity = 1 - (scrollPosition - fadeStart) / fadeRange;
//             arrowImage.style.opacity = opacity;
//         } else {
//             arrowImage.style.opacity = 1;
//         }
//     });
// });

// Card animation
const cards = document.querySelectorAll('.card');

cards.forEach((card) => {
  const cardSvg = card.querySelector('.card-svg');
  const originalColor = cardSvg.style.fill || '';

  card.addEventListener('mouseenter', () => {
    // Change the fill color of the SVG to the specified color
    const color = card.getAttribute('data-color');
    cardSvg.style.fill = color;
  });

  card.addEventListener('mouseleave', () => {
    // Reset the fill color of the SVG to its original color
    cardSvg.style.fill = originalColor;
  });
});

///////// Carousel JS ///////////
document.querySelectorAll('.carousel-btn').forEach(btn => {
  btn.addEventListener('mouseover', function() {
      // Get the image URL, title, and description from data attributes
      const newImageUrl = this.getAttribute('data-img-src');
      const newTitle = this.getAttribute('data-title');
      const newDescription = this.getAttribute('data-description');

      // Update the image, title, and description
      document.getElementById('default-carousel-img').src = newImageUrl;
      document.querySelector('.carousel-title').textContent = newTitle;
      document.querySelector('.carousel-description').textContent = newDescription;

      // Update the button background color
      document.querySelectorAll('.carousel-btn, #default-carousel-btn').forEach(btn => {
          btn.classList.remove('bg-blue-700');
      });
      this.classList.add('bg-blue-700');
  });
});


///// Timeline /////
 const timelineBoxes = document.querySelectorAll('.timeline-box');

 // Add event listeners for hover events
 timelineBoxes.forEach((box) => {
   // Add hover-in event listener
   box.addEventListener('mouseenter', () => {
     // Remove border-gray-700 and add border-blue-700 class to the timeline-box
     box.classList.remove('border-gray-700');
     box.classList.add('border-blue-700');

     // Find the associated timeline-box-ball using the data attribute
     const ballId = box.getAttribute('data-ball');
     const ball = document.getElementById(ballId);

     // Update the class of the timeline-box-ball
     if (ball) {
       ball.classList.remove('bg-gray-900');
       ball.classList.add('bg-blue-700');
     }
   });

   // Add hover-out event listener
   box.addEventListener('mouseleave', () => {
     // Remove border-blue-700 and add border-gray-700 class to the timeline-box
     box.classList.remove('border-blue-700');
     box.classList.add('border-gray-700');

     // Find the associated timeline-box-ball using the data attribute
     const ballId = box.getAttribute('data-ball');
     const ball = document.getElementById(ballId);

     // Update the class of the timeline-box-ball
     if (ball) {
       ball.classList.remove('bg-blue-700');
       ball.classList.add('bg-gray-900');
     }
   });
 });