<header>
    <div class="container">
        <div class="header-nav">
            <div class="logo">
                <figure class="position-relative mb-0">
                    <img src="./public/images/logo.svg" alt="" class="image-fill">
                </figure>
            </div>

            <nav>

                <div class="mobile-menu">
                    <ul>
                        <li>
                            <div class="custom-select-wrapper p-0 m-0 mobile-login" id="login-select-wrapper">
                                <div class="custom-select-trigger p-0 m-0">
                                    <span class="icon">
                                        <img src="./public/images/user.svg" alt="">
                                    </span>
                                    <span class="selected-value login">
                                    </span>
                                </div>
                                <div class="custom-options">
                                    <div class="option" data-value="user-login">User Login</div>
                                    <div class="option" data-value="admin-login">Admin Login</div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <button class="btn search-btn" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">
                                <span class="search-icon">
                                    <img src="./public/images/search-icon2.svg" alt="">
                                </span>
                            </button>
                        </li>
                        <li class="d-flex align-items-center">
                            <button class="btn offcanvas-btn" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                <span></span><span></span>
                            </button>
                        </li>


                    </ul>
                </div>


                <ul class="desktop-menu">
                    <div class="main-menuHeader">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Our Works</a></li>
                        <li><a href="#">Our Process</a></li>
                    </div>
                    <!-- <li class="search_wrap">
                        <div class="search-field">
                            <input type="text" placeholder="Search clothes. . . ">
                            <span class="search-icon">
                                <img src="./public/images/search-icon.svg" alt="">
                            </span>

                            <div class="search-result d-none">
                                <ul>
                                    <li>
                                        <a href="#">Result 1</a>
                                    </li>
                                    <li>
                                        <a href="#">Result 2</a>
                                    </li>
                                    <li>
                                        <a href="#">Result 3</a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </li> -->

                    <li class="other-options">
                        <!-- <a href="">
                            <div class="cart">
                                <img src="./public/images/cart.svg" alt="">
                            </div>
                        </a> -->
                        <!-- <div class="custom-select-wrapper" id="login-select-wrapper">
                            <div class="custom-select-trigger">
                                <span class="selected-value">Login</span>
                                <span class="chevron"></span>
                            </div>
                            <div class="custom-options">
                                <div class="option" data-value="user-login">User Login</div>
                                <div class="option" data-value="admin-login">Admin Login</div>
                            </div>
                        </div> -->

                        <div class="custom-select-wrapper lang-select-wrapper" id="lang-select-wrapper">
                            <div class="custom-select-trigger">
                                <span class="selected-value">EN</span>
                                <span class="chevron"></span>
                            </div>
                            <div class="custom-options">
                                <div class="option" data-value="en">English (EN)</div>
                                <div class="option" data-value="es">Español (ES)</div>
                                <div class="option" data-value="fr">Français (FR)</div>
                            </div>
                        </div>

                        <div>
                            <a href="#" class="btn btn-secondary">Contact us</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="offcanvas offcanvas-end header-offcanvas" tabindex="-1" id="offcanvasRight"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">

                    <div class="hamburger-menu">
                        <ul>
                            <li>
                                <div class="accordion" id="accordionAllProduct">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingAllProduct">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseAllProduct" aria-expanded="true"
                                                aria-controls="collapseAllProduct">
                                                All Products
                                            </button>
                                        </h2>

                                        <div id="collapseAllProduct" class="accordion-collapse collapse show"
                                            aria-labelledby="headingAllProduct" data-bs-parent="#accordionAllProduct">
                                            <div class="accordion-body">
                                                <div class="submenu">
                                                    <ul>
                                                        <li><a href="#">Product 1</a></li>
                                                        <li><a href="#">Product 2</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>

                            </li>
                            <li>
                                <a href="">Business Cards
                                </a>
                            </li>
                            <li>
                                <a href="">Marketing Materials</a>
                            </li>
                            <li>
                                <a href="">Rubber Stamps & Inks</a>
                            </li>
                            <li>
                                <a href="">Stationery, Letterheads & Notebooks</a>
                            </li>
                            <li>
                                <a href="">Stickers, Packaging & Labels</a>
                            </li>
                            <li>
                                <a href="">Acrylic Products</a>
                            </li>
                            <li>
                                <a href="">Design Services</a>
                            </li>
                            <li>
                                <a href="#" class="">Contact us</a>
                            </li>
                        </ul>

                    </div>

                </div>
            </div>

            <!-- search offcanvas -->

            <div class="offcanvas offcanvas-top search-offcnavas" tabindex="-1" id="offcanvasTop"
                aria-labelledby="offcanvasTopLabel">
                <div class="offcanvas-header">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="search_wrap">
                        <div class="search-field">
                            <input type="text" placeholder="Search clothes. . . " />
                            <span class="search-icon">
                                <img src="./public/images/search-icon.svg" alt="">
                            </span>

                            <div class="search-result">
                                <ul>
                                    <li>
                                        <a href="#">Result 1</a>
                                    </li>
                                    <li>
                                        <a href="#">Result 2</a>
                                    </li>
                                    <li>
                                        <a href="#">Result 3</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="new-header-nav d-none d-xl-block">
        <div class="container">
            <nav class="nw-nav-links">
                <ul>
                    <li class="submenuwrap">
                        <a href="">All Products
                            <span class="down-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                    fill="none">
                                    <path d="M4 7L10 13L16 7" stroke="white" stroke-width="2" />
                                </svg>
                            </span>
                        </a>
                        <div class="submenu">
                            <ul>
                                <li>
                                    <a href="">Product 1</a>
                                </li>
                                <li>
                                    <a href="">Product 1</a>
                                </li>
                                <li>
                                    <a href="">Product 1</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="megamenu-link">
                        <a href="">
                            Business Cards
                        </a>
                        <div class="megamenu">
                            <div class="container">
                                <div class="d-flex align-items-center megamenu-wrapper">
                                    <div class="megamenu-menu">
                                        <ul>
                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        Custom Stationery
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Letterheads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Custom Letterhead Pads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Bill Books</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Envelopes</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Mousepads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Notebooks</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Bulk Letterheads</a>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </li>

                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        office Needs
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Lanyards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">ID Cards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Invoice Books</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Certificates</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Awards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Coasters</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Cash Vouchers</a>
                                                        </li>
                                                    </ul>

                                                </div>
                                            </li>
                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        notebooks
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Personlised Notebooks</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Writing Pads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Perfect Bind Notebooks</a>
                                                        </li>

                                                    </ul>

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="megamenu-image">
                                        <figure class="position-relative mb-0">
                                            <img src="./public/images/mm-1.png" alt="" class="image-fill">
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="megamenu-link">
                        <a href="">
                            Marketing
                            Material
                        </a>

                        <div class="megamenu">
                            <div class="container">
                                <div class="d-flex align-items-center megamenu-wrapper">
                                    <div class="megamenu-menu">
                                        <ul>
                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        Custom Stationery1
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Letterheads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Custom Letterhead Pads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Bill Books</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Envelopes</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Mousepads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Notebooks</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Bulk Letterheads</a>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </li>

                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        office Needs
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Lanyards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">ID Cards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Invoice Books</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Certificates</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Awards</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Coasters</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Cash Vouchers</a>
                                                        </li>
                                                    </ul>

                                                </div>
                                            </li>
                                            <li>
                                                <div class="megamenu-wrap">
                                                    <div class="title">
                                                        notebooks
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <a href="">Personlised Notebooks</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Writing Pads</a>
                                                        </li>
                                                        <li>
                                                            <a href="">Perfect Bind Notebooks</a>
                                                        </li>

                                                    </ul>

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="megamenu-image">
                                        <figure class="position-relative mb-0">
                                            <img src="./public/images/mm-1.png" alt="" class="image-fill">
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="">Stamps & Inks</a>
                    </li>
                    <li>
                        <a href="">Stationery</a>
                    </li>
                    <li>
                        <a href="">Packaging & Stickers 
                            </a>
                    </li>
                    <li>
                        <a href="">Acrylic
                            Products</a>
                    </li>
                    <li>
                        <a href="">Cloting
                            Products</a>
                    </li>
                     <li>
                        <a href="">Cloting, Caps & Bags</a>
                    </li>
                    <li>
                        <a href="">Promotional & Gifts</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</header>