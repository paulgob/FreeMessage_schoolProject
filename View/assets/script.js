// Function to send data to the server
async function sendData($data) {
    fetch("index", {
        method: "POST",
        body: $data,
    });
}

let listCards = document.querySelectorAll(".card");

function initCardsOrder(aListCards) {
    // Set z-index for each card to stack them properly
    for (let i = 0; i < aListCards.length; i++) {
        aListCards[i].style.zIndex = `${aListCards.length - i}`;
    }
}

initCardsOrder(listCards);

const container = document.querySelector("#container");

let isDragging = false;
let startX = 0;
let currentCard = null;

//  -- Drag and Swipe Functionality for the likes and dislikes --

// Helper function to get the top card
function getTopCard() {
    let topCard = container.querySelector(".card:not(.d-none)"); // Start with the first visible card
    let cardsVisible = container.querySelectorAll(".card:not(.d-none)");

    // Find the card with the highest z-index
    cardsVisible.forEach((card) => {
        if (parseInt(card.style.zIndex) > parseInt(topCard.style.zIndex)) {
            topCard = card;
        }
    });
    return topCard;
}

// Set the dragging event listeners
container.addEventListener("mousedown", (e) => {
    currentCard = getTopCard();
    if (!currentCard) return;

    isDragging = true;
    startX = e.clientX;
    currentCard.style.transition = "none";
});

// Handle mouse movement
container.addEventListener("mousemove", (e) => {
    if (!isDragging || !currentCard) return;

    const deltaX = e.clientX - startX;
    currentCard.style.transform = `translateX(${deltaX}px) rotate(${
        deltaX * 0.1
    }deg)`;
});

// Handle mouse release
container.addEventListener("mouseup", (e) => {
    if (!isDragging || !currentCard) return;

    const deltaX = e.clientX - startX;
    handleSwipe(deltaX);
});

// Same as above but for touch events
container.addEventListener("touchstart", (e) => {
    currentCard = getTopCard();
    if (!currentCard) return;

    isDragging = true;
    startX = e.touches[0].clientX;
    currentCard.style.transition = "none";
});

container.addEventListener("touchmove", (e) => {
    if (!isDragging || !currentCard) return;

    const deltaX = e.touches[0].clientX - startX;
    currentCard.style.transform = `translateX(${deltaX}px) rotate(${
        deltaX * 0.1
    }deg)`;
});

container.addEventListener("touchend", (e) => {
    if (!isDragging || !currentCard) return;

    const deltaX = e.changedTouches[0].clientX - startX;
    handleSwipe(deltaX);
});

// Function to handle swipe logic
function handleSwipe(deltaX) {
    const sensitivity = 50; // Minimum distance to consider a swipe

    // Determine if the swipe is strong enough to remove the card
    if (Math.abs(deltaX) > sensitivity) {
        currentCard.style.transition = "transform 0.3s ease-out";
        currentCard.style.transform = `translateX(${
            deltaX > 0 ? 1000 : -1000
        }px) rotate(${deltaX > 0 ? 45 : -45}deg)`;
        currentCard.style.opacity = "0";

        // Determine the like or dislike action
        let data = new FormData();

        if (deltaX > 0) {
            data.append("method", "LIKEPOST");
            data.append(
                "postID",
                currentCard.querySelector(".postId").innerText
            );

            sendData(data);
        } else {
            data.append("method", "DISLIKEPOST");
            data.append(
                "postID",
                currentCard.querySelector(".postId").innerText
            );

            sendData(data);
        }

        // Remove the card from the DOM after the animation
        setTimeout(() => {
            container.removeChild(currentCard);
        }, 300);
        currentCard = getTopCard(); // Update the current card
    } else {
        currentCard.style.transition = "transform 0.3s ease-out";
        currentCard.style.transform = "translateX(0) rotate(0)";
    }

    isDragging = false;
}

// -- Handle sort for category --

let catButtons = document.querySelectorAll(".category-btn");

catButtons.forEach((button) => {
    button.addEventListener("click", () => {
        let category = button.getAttribute("id");

        catButtons.forEach((btn) => btn.classList.remove("active")); // Remove active class from all buttons
        button.classList.add("active"); // Add active class to the clicked button

        // Display cards based on category
        switch (category) {
            case "technology":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "technology") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "gaming":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "gaming") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "sports":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "sports") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "music":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "music") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "art":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "art") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "food":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "food") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "travel":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "travel") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            case "news":
                for (let i = 0; i < listCards.length; i++) {
                    let cardCategory =
                        listCards[i].querySelector(".postCategory").innerText;

                    if (cardCategory === "news") {
                        listCards[i].classList.remove("d-none");
                        listCards[i].classList.add("d-flex");
                    } else {
                        listCards[i].classList.remove("d-flex");
                        listCards[i].classList.add("d-none");
                    }
                }
                break;

            default:
                // Show all cards
                for (let i = 0; i < listCards.length; i++) {
                    listCards[i].classList.remove("d-none");
                    listCards[i].classList.add("d-flex");
                }
                break;
        }
    });
});

let filterButtons = document.querySelectorAll(".filter-btn");

filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
        let filter = button.getAttribute("id");

        filterButtons.forEach((btn) => btn.classList.remove("active")); // Remove active class from all buttons
        button.classList.add("active"); // Add active class to the clicked button

        // Display cards based on filter
        switch (filter) {
            case "most-recent":
                // Convert list to Array for sorting
                listCards = Array.from(listCards).sort((a, b) => {
                    // Use the postId as a filter for most recent
                    const idA = parseInt(
                        a.querySelector(".postId").innerText,
                        10
                    );
                    const idB = parseInt(
                        b.querySelector(".postId").innerText,
                        10
                    );
                    return idB - idA;
                });
                initCardsOrder(listCards);
                getTopCard();
                break;

            case "most-liked":
                // Convert list to Array for sorting
                listCards = Array.from(listCards).sort((a, b) => {
                    // Use the number of likes as a filter for most liked
                    const likesA = parseInt(
                        a.querySelector(".postLike").innerText,
                        10
                    );
                    const likesB = parseInt(
                        b.querySelector(".postLike").innerText,
                        10
                    );
                    return likesB - likesA;
                });
                initCardsOrder(listCards);
                getTopCard();
                break;

            default:
                break;
        }
    });
});
