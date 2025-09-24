const mobileMenuButton = document.querySelector('.mobile-menu-button');
const navLinks = document.querySelector('.nav-links');

mobileMenuButton.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});

// Featured medicines data
const medicines = [
    {
        name: "Amoxicillin",
        description: "Antibiotic used to treat bacterial infections",
        price: "30 rupees per strip",
        category: "Antibiotics",
        popular: true
    },
    {
        name: "Lisinopril",
        description: "Used to treat high blood pressure",
        price: "15 rupees per strip",
        category: "Blood Pressure",
        popular: false
    },
    {
        name: "Metformin",
        description: "Used to treat type 2 diabetes",
        price: "8 rupees per strip",
        category: "Diabetes",
        popular: true
    }
];

// Populate featured medicines
const medicinesGrid = document.querySelector('.medicines-grid');

medicines.forEach(medicine => {
    const card = document.createElement('div');
    card.className = 'medicine-card';
    card.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 style="font-weight: 600;">${medicine.name}</h3>
            ${medicine.popular ? '<span class="popular-tag">Popular</span>' : ''}
        </div>
        <p style="color: var(--primary); font-weight: 500; margin-bottom: 0.5rem;">${medicine.category}</p>
        <p style="color: var(--text-light); margin-bottom: 1.5rem;">${medicine.description}</p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 600; font-size: 1.25rem;">${medicine.price}</span>
            <button class="sign-in-btn" style="padding: 0.5rem 1rem;">Add to Cart</button>
        </div>
    `;
    medicinesGrid.appendChild(card);
});

// Testimonials data
const testimonials = [
    {
        content: "MedDrop has completely changed how I manage my medications. The delivery is always on time!",
        author: "chetan krishna ",
        role: "Regular Customer"
    },
    {
        content: "As someone with mobility issues, having medications delivered is a game changer.",
        author: "sai kumar",
        role: "Customer"
    },
    {
        content: "The automatic refill feature ensures I never run out of my essential medications.",
        author: "sai",
        role: "Monthly Subscriber"
    }
];

// Populate testimonials
const testimonialsGrid = document.querySelector('.testimonials-grid');

testimonials.forEach(testimonial => {
    const card = document.createElement('div');
    card.className = 'testimonial-card';
    card.innerHTML = `
        <p style="font-size: 1.125rem; margin-bottom: 1.5rem;">"${testimonial.content}"</p>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 3rem; height: 3rem; background: var(--primary); border-radius: 50%;"></div>
            <div>
                <h4 style="font-weight: 600;">${testimonial.author}</h4>
                <p style="color: var(--text-light);">${testimonial.role}</p>
            </div>
        </div>
    `;
    testimonialsGrid.appendChild(card);
});

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Add hover effect to buttons
const buttons = document.querySelectorAll('button');
buttons.forEach(button => {
    button.addEventListener('mouseover', () => {
        button.style.transform = 'translateY(-2px)';
    });
    button.addEventListener('mouseout', () => {
        button.style.transform = 'translateY(0)';
    });
});
