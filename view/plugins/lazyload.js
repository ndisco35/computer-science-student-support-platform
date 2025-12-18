
     document.addEventListener("DOMContentLoaded", function () {
  const lazyContents = document.querySelectorAll(".lazy-content");

  function handleIntersection(entries, observer) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = 1;
        entry.target.style.transform = "translateX(0)";
        observer.unobserve(entry.target);
      }
    });
  }

  const options = {
    rootMargin: "0px",
    threshold: 0.4, // Adjust this value as needed
  };

  const observer = new IntersectionObserver(handleIntersection, options);

  // Observe each lazy content element
  lazyContents.forEach((lazyContent) => {
    observer.observe(lazyContent);
  });
});

