// Enhanced bottle rotation based on cursor movement
(function() {
  const bottleWrapper = document.getElementById('bottleWrapper');
  const bottleImage = document.getElementById('bottleImage');
  
  if (!bottleWrapper || !bottleImage) return;

  let isHovering = false;
  let currentRotation = 0;
  let targetRotation = 0;
  let mouseX = 0;
  let mouseY = 0;
  let animationFrameId = null;

  // Get center position of bottle
  function getBottleCenter() {
    const rect = bottleWrapper.getBoundingClientRect();
    return {
      x: rect.left + rect.width / 2,
      y: rect.top + rect.height / 2
    };
  }

  // Calculate rotation based on mouse position
  function calculateRotation(e) {
    const center = getBottleCenter();
    const deltaX = e.clientX - center.x;
    const deltaY = e.clientY - center.y;
    
    // Calculate angle in radians, then convert to degrees
    const angle = Math.atan2(deltaY, deltaX) * (180 / Math.PI);
    
    // Normalize to 0-360 range
    return (angle + 90 + 360) % 360;
  }

  // Smooth rotation animation
  function animateRotation() {
    if (!isHovering) {
      // Gradually return to original position when not hovering
      targetRotation = 0;
    }

    // Smooth interpolation
    const diff = targetRotation - currentRotation;
    const normalizedDiff = ((diff % 360) + 540) % 360 - 180; // Handle wrap-around
    
    currentRotation += normalizedDiff * 0.15; // Smoothing factor
    
    // Apply rotation with 3D transform for better visual effect
    bottleImage.style.transform = `rotate(${currentRotation}deg) rotateY(${Math.sin(currentRotation * Math.PI / 180) * 5}deg)`;
    
    if (Math.abs(normalizedDiff) > 0.1 || isHovering) {
      animationFrameId = requestAnimationFrame(animateRotation);
    }
  }

  // Mouse move handler
  function handleMouseMove(e) {
    if (!isHovering) return;
    
    mouseX = e.clientX;
    mouseY = e.clientY;
    targetRotation = calculateRotation(e);
    
    if (!animationFrameId) {
      animateRotation();
    }
  }

  // Mouse enter handler
  bottleWrapper.addEventListener('mouseenter', (e) => {
    isHovering = true;
    mouseX = e.clientX;
    mouseY = e.clientY;
    targetRotation = calculateRotation(e);
    animateRotation();
  });

  // Mouse leave handler
  bottleWrapper.addEventListener('mouseleave', () => {
    isHovering = false;
    targetRotation = 0;
  });

  // Mouse move handler
  bottleWrapper.addEventListener('mousemove', handleMouseMove);

  // Touch support for mobile devices
  let touchStartX = 0;
  let touchStartY = 0;
  let isTouching = false;

  bottleWrapper.addEventListener('touchstart', (e) => {
    isTouching = true;
    const touch = e.touches[0];
    touchStartX = touch.clientX;
    touchStartY = touch.clientY;
    isHovering = true;
    targetRotation = calculateRotation(touch);
    animateRotation();
  });

  bottleWrapper.addEventListener('touchmove', (e) => {
    if (!isTouching) return;
    e.preventDefault();
    const touch = e.touches[0];
    mouseX = touch.clientX;
    mouseY = touch.clientY;
    targetRotation = calculateRotation(touch);
  });

  bottleWrapper.addEventListener('touchend', () => {
    isTouching = false;
    isHovering = false;
    targetRotation = 0;
  });
})();

// Counter animation
(function() {
  const statNumbers = document.querySelectorAll('.stat-number');
  
  function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-target'));
    const duration = 2000;
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;

    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      element.textContent = Math.floor(current);
    }, 16);
  }

  function checkVisibility() {
    statNumbers.forEach((stat) => {
      const rect = stat.getBoundingClientRect();
      const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
      
      if (isVisible && !stat.hasAttribute('data-animated')) {
        stat.setAttribute('data-animated', 'true');
        animateCounter(stat);
      }
    });
  }

  // Check on load and scroll
  window.addEventListener('load', checkVisibility);
  window.addEventListener('scroll', checkVisibility);
  checkVisibility();
})();

// Consultation form submission handler
(function() {
  const consultationForm = document.getElementById('consultation-form');
  
  if (!consultationForm) return;

  const submitButton = consultationForm.querySelector('.consultation-submit-button');
  const submitText = consultationForm.querySelector('.consultation-submit-text');
  const originalSubmitText = submitText ? submitText.textContent : 'Submit';

  // Create message container for success/error messages
  let messageContainer = null;
  
  function showMessage(message, isSuccess) {
    // Remove existing message if any
    if (messageContainer) {
      messageContainer.remove();
    }

    // Create message container
    messageContainer = document.createElement('div');
    messageContainer.className = `consultation-message ${isSuccess ? 'consultation-message-success' : 'consultation-message-error'}`;
    messageContainer.textContent = message;
    
    // Insert before submit button
    const submitFieldGroup = consultationForm.querySelector('.consultation-field-submit');
    if (submitFieldGroup) {
      submitFieldGroup.parentNode.insertBefore(messageContainer, submitFieldGroup);
    }

    // Auto-remove success message after 5 seconds
    if (isSuccess) {
      setTimeout(() => {
        if (messageContainer) {
          messageContainer.remove();
          messageContainer = null;
        }
      }, 5000);
    }
  }

  consultationForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Disable submit button
    if (submitButton) {
      submitButton.disabled = true;
      if (submitText) {
        submitText.textContent = 'Sending...';
      }
    }

    // Get form data
    const formData = new FormData(consultationForm);
    
    try {
      const response = await fetch(consultationForm.action, {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        showMessage(result.message || 'Thank you for your consultation request! We will get back to you soon.', true);
        // Reset form
        consultationForm.reset();
      } else {
        showMessage(result.message || 'Sorry, there was an error sending your request. Please try again later.', false);
      }
    } catch (error) {
      console.error('Form submission error:', error);
      showMessage('Sorry, there was an error sending your request. Please try again later.', false);
    } finally {
      // Re-enable submit button
      if (submitButton) {
        submitButton.disabled = false;
        if (submitText) {
          submitText.textContent = originalSubmitText;
        }
      }
    }
  });
})();

// Scroll to Top Button
(function() {
  const scrollToTopBtn = document.getElementById('scrollToTop');
  
  if (!scrollToTopBtn) return;

  // Show/hide button based on scroll position
  function toggleScrollButton() {
    if (window.pageYOffset > 300) {
      scrollToTopBtn.classList.add('visible');
    } else {
      scrollToTopBtn.classList.remove('visible');
    }
  }

  // Scroll to top when button is clicked
  scrollToTopBtn.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // Listen for scroll events
  window.addEventListener('scroll', toggleScrollButton);
  toggleScrollButton(); // Check initial state
})();

// Mobile Menu Toggle
(function() {
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
  const sidebar = document.getElementById('sidebar');
  
  if (!mobileMenuToggle || !sidebar) return;

  mobileMenuToggle.addEventListener('click', () => {
    const isOpen = sidebar.classList.toggle('mobile-open');
    mobileMenuToggle.classList.toggle('active');
    mobileMenuToggle.setAttribute('aria-expanded', isOpen);
    
    // Prevent body scroll when menu is open
    if (isOpen) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (sidebar.classList.contains('mobile-open') && 
        !sidebar.contains(e.target) && 
        !mobileMenuToggle.contains(e.target)) {
      sidebar.classList.remove('mobile-open');
      mobileMenuToggle.classList.remove('active');
      mobileMenuToggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });

  // Close menu when clicking on a sidebar item (mobile)
  const sidebarItems = sidebar.querySelectorAll('.sidebar-item');
  sidebarItems.forEach(item => {
    item.addEventListener('click', () => {
      if (window.innerWidth <= 680) {
        sidebar.classList.remove('mobile-open');
        mobileMenuToggle.classList.remove('active');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  });

  // Handle window resize
  window.addEventListener('resize', () => {
    if (window.innerWidth > 680) {
      sidebar.classList.remove('mobile-open');
      mobileMenuToggle.classList.remove('active');
      mobileMenuToggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });
})();
