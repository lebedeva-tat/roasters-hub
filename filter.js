document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.menu-card');

    buttons.forEach(button => {
        button.addEventListener('click', () => {

            buttons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filterValue = button.getAttribute('data-filter');


            cards.forEach(card => {
                const cardCountry = card.getAttribute('data-country');
                
                if (filterValue === 'all' || filterValue === cardCountry) {
                    card.style.display = 'block'; 
                } else {
                    card.style.style.display = 'none'; 
                }
            });
        });
    });
});