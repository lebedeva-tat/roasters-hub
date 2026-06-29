document.addEventListener('DOMContentLoaded', () => {
    const reviewForm = document.getElementById('review-form');
    const reviewsContainer = document.getElementById('reviews-container');


    function createReviewCard(name, text) {
        const reviewCard = document.createElement('div');
        reviewCard.classList.add('review-card');

        reviewCard.innerHTML = `
            <div class="review-avatar">
                <img src="img/avatar-placeholder.png" alt="Аватар ${name}">
            </div>
            <div class="review-content">
                <h3 class="review-author">${name}</h3>
                <p class="review-text">${text}</p>
            </div>
        `;
        return reviewCard;
    }


    const savedReviews = JSON.parse(localStorage.getItem('userReviews')) || [];
    savedReviews.forEach(review => {
        const newCard = createReviewCard(review.name, review.text);
        reviewsContainer.appendChild(newCard); 
    });

    reviewForm.addEventListener('submit', (e) => {
        e.preventDefault(); 


        const nameInput = document.getElementById('form-name');
        const textInput = document.getElementById('form-text');

        const userName = nameInput.value.trim();
        const userText = textInput.value.trim();

        if (userName && userText) {

            const newCard = createReviewCard(userName, userText);
            reviewsContainer.appendChild(newCard);

   
            savedReviews.push({ name: userName, text: userText });
            localStorage.setItem('userReviews', JSON.stringify(savedReviews));


            reviewForm.reset();
        }
    });
});