const menu = document.querySelector('#menu-btn');
const navbar = document.querySelector('.header .navbar');

if (menu && navbar) {
    const toggleMenu = () => {
        const isOpen = navbar.classList.toggle('active');
        menu.classList.toggle('fa-times', isOpen);
        menu.setAttribute('aria-expanded', String(isOpen));
    };

    menu.addEventListener('click', toggleMenu);
    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            toggleMenu();
        }
    });

    window.addEventListener('scroll', () => {
        navbar.classList.remove('active');
        menu.classList.remove('fa-times');
        menu.setAttribute('aria-expanded', 'false');
    });
}

if (typeof Swiper !== 'undefined') {
    const homeSlider = document.querySelector('.home-slider');
    if (homeSlider) {
        new Swiper(homeSlider, {
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    }

    const reviewsSlider = document.querySelector('.reviews-slider');
    if (reviewsSlider) {
        new Swiper(reviewsSlider, {
            loop: true,
            spaceBetween: 20,
            autoHeight: true,
            grabCursor: true,
            breakpoints: {
                640: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    }
}

const loadMoreBtn = document.querySelector('.home-packages .load-more .btn');
if (loadMoreBtn) {
    let currentItem = 3;
    loadMoreBtn.addEventListener('click', (event) => {
        const boxes = [...document.querySelectorAll('.home-packages .box-container .box')];
        for (let index = currentItem; index < Math.min(currentItem + 3, boxes.length); index += 1) {
            boxes[index].style.display = 'inline-block';
        }

        currentItem += 3;
        if (currentItem >= boxes.length) {
            event.preventDefault();
            loadMoreBtn.style.display = 'none';
        }
    });
}
