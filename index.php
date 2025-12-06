<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Click Art</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="./common.css">
    <link rel="stylesheet" href="Components/PrintingPartner/PrintingPartner.css">
    <link rel="stylesheet" href="Components/WhatWeDo/style.css">
    <link rel="stylesheet" href="Components/ExploreCategories/expolorecatergories.css">
    <link rel="stylesheet" href="Components/BestSellers/bestsellers.css">
    <link rel="stylesheet" href="Components/EveryThingBrand/style.css">
    <link rel="stylesheet" href="Components/NewLaunches/style.css">
    <link rel="stylesheet" href="Components/PromoteBrand/style.css">
    <link rel="stylesheet" href="Components/PartnersSlider/style.css">
    <link rel="stylesheet" href="Components/FindOurStore/style.css">
    <link rel="stylesheet" href="Components/Footer/style.css">
    <link rel="stylesheet" href="Components/Header/style.css">
    <link rel="stylesheet" href="Components/HomeBanner/style.css">
</head>

<body>
    <?php include('Components/Header/index.php'); ?>
    <main>
        <?php include('Components/HomeBanner/index.php'); ?>
        <?php include('Components/PrintingPartner/index.php'); ?>
        <?php include('Components/WhatWeDo/index.php'); ?>
        <?php include('Components/ExploreCategories/index.php'); ?>
        <?php include('Components/BestSellers/index.php'); ?>
        <?php include('Components/PromoteBrand/index.php'); ?>
        <?php include('Components/NewLaunches/index.php'); ?>
        <?php include('Components/EveryThingBrand/index.php'); ?>
        <?php include('Components/PartnersSlider/index.php'); ?>
        <?php include('Components/FindOurStore/index.php'); ?>
    </main>
    <?php include('Components/Footer/index.php'); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script>
        const swiper = new Swiper('.newlaunchesswiper', {
            // loop: true, // Enable continuous loop
            navigation: {
                nextEl: '.custom-swiper-button-next',
                prevEl: '.custom-swiper-button-prev',
            },
            slidesPerView: 1.2, // You can set multiple slides per view
            spaceBetween: 40,
            breakpoints: {
                320: {
                    slidesPerView: 1.2, // You can set multiple slides per view
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2.2, // You can set multiple slides per view
                    spaceBetween: 25,
                },
                992: {
                    slidesPerView: 2, // You can set multiple slides per view
                    spaceBetween: 40,
                },
                1200: {
                    slidesPerView: 2.2, // You can set multiple slides per view

                }
            }
        });

        const promoteswiper = new Swiper('.promotebrand-section .promoteswiper', {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

        });

         const wedoswiper = new Swiper('.weDobrand-section .weDoswiper', {
             slidesPerView: 3,
             spaceBetween: 30,
             loop: true,
             autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

        });


        const partnerswiper = new Swiper('.partnerswiper', {
            loop: true, // Enables infinite loop
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },
            slidesPerView: "auto",
            spaceBetween: 20, // optional
            speed: 1500, // controls animation speed (optional)
            // breakpoints: {
            //     320: {
            //         slidesPerView: 1.5, // You can set multiple slides per view
            //         spaceBetween: 20,
            //     },
            //     768: {
            //         slidesPerView: 3, // You can set multiple slides per view
            //         spaceBetween: 25,
            //     },
            //     992: {
            //         slidesPerView: 4, // You can set multiple slides per view
            //         spaceBetween: 25,
            //     },
            //     1200: {
            //         slidesPerView: 5, // You can set multiple slides per view

            //     }
            // }
        });

         const partnerswiper2 = new Swiper('.partnerswiper2', {
            loop: true, // Enables infinite loop
            autoplay: {
                delay: 00,
                disableOnInteraction: false,
                    reverseDirection: true, // Ensures movement from left to right

            },
            
            slidesPerView: "auto",
            spaceBetween: 20, // optional
            speed: 1500, // controls animation speed (optional)
            // breakpoints: {
            //     320: {
            //         slidesPerView: 1.5, // You can set multiple slides per view
            //         spaceBetween: 20,
            //     },
            //     768: {
            //         slidesPerView: 3, // You can set multiple slides per view
            //         spaceBetween: 25,
            //     },
            //     992: {
            //         slidesPerView: 4, // You can set multiple slides per view
            //         spaceBetween: 25,
            //     },
            //     1200: {
            //         slidesPerView: 5, // You can set multiple slides per view

            //     }
            // }
        });

        var homeswiper = new Swiper(".homeswiper", {
            spaceBetween: 30,
            effect: "fade",        
        });

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Select all custom select box wrappers on the page
            const selectWrappers = document.querySelectorAll('.custom-select-wrapper');

            selectWrappers.forEach(wrapper => {
                const trigger = wrapper.querySelector('.custom-select-trigger');
                const optionsContainer = wrapper.querySelector('.custom-options');
                const selectedValueSpan = wrapper.querySelector('.selected-value');
                const options = optionsContainer.querySelectorAll('.option');

                // Function to toggle the dropdown
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevents the body click from closing it immediately
                    // Close any other open dropdowns first
                    closeAllSelects(wrapper);
                    // Toggle the 'open' class on the current wrapper
                    wrapper.classList.toggle('open');
                });

                // Add click listener to each option
                options.forEach(option => {
                    option.addEventListener('click', () => {
                        const newValue = option.textContent;
                        const dataValue = option.getAttribute('data-value');

                        // 1. Update the visible text
                        selectedValueSpan.textContent = newValue;

                        // 2. You could also update a hidden input here if this was a form element
                        console.log(`Selected Value: ${dataValue} - Display Text: ${newValue}`);

                        // 3. Close the dropdown after selection
                        wrapper.classList.remove('open');

                        // OPTIONAL: Add active/selected styling to the chosen option
                        options.forEach(opt => opt.classList.remove('selected'));
                        option.classList.add('selected');
                    });
                });
            });

            // Function to close all select boxes except the one passed as the current element
            function closeAllSelects(currentElement) {
                selectWrappers.forEach(wrapper => {
                    if (wrapper !== currentElement) {
                        wrapper.classList.remove('open');
                    }
                });
            }

            // Close the dropdown when clicking anywhere else on the document
            document.addEventListener('click', (e) => {
                // Check if the click target is outside of any custom select wrapper
                if (!e.target.closest('.custom-select-wrapper')) {
                    closeAllSelects(null); // Passing null closes all
                }
            });
        });
    </script>

</body>

</html>