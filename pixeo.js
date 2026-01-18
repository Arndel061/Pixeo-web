// Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
      });
    });
   // Interactive Background Color Change
    const body = document.body;
    const colorPicker = document.createElement('input');
    colorPicker.type = 'color';
    colorPicker.value = '#ffffff'; // Default white
    colorPicker.addEventListener('input', (event) => {
      body.style.backgroundColor = event.target.value;
    });
    document.body.appendChild(colorPicker);
    // JavaScript for any custom interactive functionality (optional)
    