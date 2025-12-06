<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cards details page</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="./common.css">
    <link rel="stylesheet" href="Components/CardDetailsBanner/style.css">
    <link rel="stylesheet" href="Components/DetailOverview/style.css">
    <link rel="stylesheet" href="Components/FindOurStore/style.css">
    <link rel="stylesheet" href="Components/Footer/style.css">
    <link rel="stylesheet" href="Components/Header/style.css">

</head>

<body>
    <?php include('Components/Header/index.php'); ?>
    <main>
        <?php include('Components/CardDetailsBanner/index.php'); ?>
        <?php include('Components/DetailOverview/index.php'); ?>
        <?php include('Components/FindOurStore/index.php'); ?>
    </main>
    <?php include('Components/Footer/index.php'); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script>
            var swiper = new Swiper(".mySwiperDetais", {
            spaceBetween: 10,
            slidesPerView: 4,
            freeMode: true,
            watchSlidesProgress: true,
            });
            var swiper2 = new Swiper(".mySwiperDeatil2", {
            spaceBetween: 10,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            thumbs: {
                swiper: swiper,
            },
            });
            
            // card details forms
            document.querySelectorAll("select").forEach(select => {
            select.addEventListener("change", () => {
                console.log(`${select.id}: ${select.value}`);
            });
            });

            document.getElementById("fileUpload").addEventListener("change", e => {
            const fileName = e.target.files[0]?.name || "No file selected";
            document.querySelector(".upload-btn").textContent = fileName;
            });

            
            // Tab Switching
            const tabs = document.querySelectorAll(".tabBtn");
            const panes = document.querySelectorAll(".tab-pane");

            tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                // Remove active from all
                tabs.forEach(btn => btn.classList.remove("active"));
                panes.forEach(pane => pane.classList.remove("active"));

                // Add active to current
                tab.classList.add("active");
                document.getElementById(tab.dataset.tab).classList.add("active");
            });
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