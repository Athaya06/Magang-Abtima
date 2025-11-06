let currentIndex = 0;
const testimonialEl = document.querySelector(".testimonial");

function showTestimonial(index) {
    const t = testimonials[index];
    testimonialEl.innerHTML = `
        <p class="italic mb-4">"${t.quote}"</p>
        <h4 class="font-semibold">${t.name}</h4>
        <span class="text-sm text-gray-500">${t.role}</span>
    `;
}

setInterval(() => {
    currentIndex = (currentIndex + 1) % testimonials.length;
    showTestimonial(currentIndex);
}, 3000);

showTestimonial(currentIndex);

