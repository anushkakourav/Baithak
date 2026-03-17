// Dark/Light mode toggle
const toggleBtn = document.querySelector('.toggle-btn');
toggleBtn.addEventListener('click', () => {
    document.body.classList.toggle('light-mode');
    if(document.body.classList.contains('light-mode')){
        toggleBtn.textContent = 'Dark Mode';
    } else {
        toggleBtn.textContent = 'Light Mode';
    }
});

// Shayari search filter
const searchInput = document.getElementById('shayariSearch');
if(searchInput){
    searchInput.addEventListener('input', () => {
        const filter = searchInput.value.toLowerCase();
        const cards = document.querySelectorAll('.shayari-card');
        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            if(text.includes(filter)){
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}
// Event listeners
if(searchInput){
    searchInput.addEventListener('input', filterShayari);
}
if(categorySelect){
    categorySelect.addEventListener('change', filterShayari);
}
// Dynamic background based on category
const body = document.body;
const category = body.getAttribute('data-category');
const backgrounds = {
    home: "images/home.jpg",
    love: "images/love.jpg",
    sad: "images/sad.jpg",
    friendship: "images/friendship.jpg",
    motivational: "images/motivational.jpg"
};

const bgImage = backgrounds[category] || backgrounds.home;
body.style.backgroundImage = `linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('${bgImage}')`;