<?php get_header(); ?>

<style>
    /* Auto-Blinking Title Dots */

    /*last updated on 03/03/26 fixing the shop now btn text and arrow alignment and why the storage hub section */

    @keyframes titleDotBlink {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.3;
            transform: scale(0.7);
        }
    }

    /* Slide Base Styling for ALL applicable buttons (except cart) */
    .special-deal,
    .btn-shop-now,
    .btn-shop-now-small,
    .btn-console-shop,
    .more-link {
        display: inline-flex !important;
        white-space: nowrap !important;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        position: relative;
        overflow: hidden;
        z-index: 1;
        background: transparent !important;
        color: #fff !important;
        transition: color 0.4s ease, border 0.4s ease;
        border: 1px solid #E60000 !important;
        /* Ensure base border for transition */
        width: fit-content !important;
        min-width: 140px;
        /* Minimum reasonable width */
        margin: 0 auto;
        /* Center in flex containers */
    }

    /* Promo Shop Link - smaller button for promo cards */
    .promo-shop-link {
        display: inline-flex !important;
        white-space: nowrap !important;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        position: relative;
        overflow: hidden;
        z-index: 1;
        background: transparent !important;
        color: #fff !important;
        transition: color 0.4s ease, border 0.4s ease;
        border: 1px solid #E60000 !important;
        width: fit-content !important;
        min-width: auto;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Specific radius for Shop Now */
    .btn-shop-now,
    .btn-shop-now-small {
        border-radius: 6px;
    }

    .special-deal:hover,
    .btn-shop-now:hover,
    .btn-shop-now-small:hover,
    .btn-console-shop:hover,
    .promo-shop-link:hover,
    .more-link:hover {
        border-color: #fff !important;
        /* Border turns white on hover */
    }

    /* Slide Pseudo-element */
    .special-deal::before,
    .btn-shop-now::before,
    .btn-shop-now-small::before,
    .btn-console-shop::before,
    .promo-shop-link::before,
    .more-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #E60000;
        z-index: -1;
        transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
        transform-origin: right;
        /* Slides out towards the right corner */
    }

    /* Hover State - Slide out background */
    .special-deal:hover::before,
    .btn-shop-now:hover::before,
    .btn-shop-now-small:hover::before,
    .btn-console-shop:hover::before,
    .promo-shop-link:hover::before,
    .more-link:hover::before {
        transform: scaleX(0);
    }

    .section-title .title-dot,
    .section-title .red-dot {
        animation: titleDotBlink 1.5s ease-in-out infinite !important;
    }

    /* Disable hover-triggered blinking on section titles */
    .section-title:hover .title-dot,
    .section-title:hover .red-dot,
    .section-header:hover .title-dot,
    .section-header:hover .red-dot {
        animation: titleDotBlink 1.5s ease-in-out infinite !important;
    }

    .product-card-white {
        position: relative;
        z-index: 1;
    }

    .product-card-white:hover {
        z-index: 10000;
    }

    /* Global Overlay */
    #global-hover-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.8);
        z-index: 99998;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.4s ease 0s;
    }

    #global-hover-overlay.active {
        opacity: 1;
        transition: opacity 0.4s ease 0.5s;
    }

    /* Global Popup */
    #global-hover-popup {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.9);
        width: 400px;
        height: 400px;
        background: #111;
        padding: 10px;
        border-radius: 12px;
        border: 2px solid #ff3e3e;
        box-shadow: 0 0 30px rgba(255, 62, 62, 0.25);
        z-index: 99999;
        opacity: 0;
        pointer-events: none;
        display: flex;
        justify-content: center;
        align-items: center;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: opacity 0.4s ease 0s, transform 0.4s ease 0s;
    }

    #global-hover-popup.active {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
        transition: opacity 0.4s ease 0.5s, transform 0.4s ease 0.5s;
        pointer-events: auto;
    }

    #global-hover-popup img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Hide local popup but keep it in DOM as data source */
    .product-card-white .hover-image-popup,
    .ram-card .hover-image-popup {
        display: none !important;
    }

    /* New Model Navigation Arrows */
    .new-model-wrapper {
        position: relative;
    }

    .nm-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        z-index: 10;
        /* Basic styling to ensure visibility and clickability */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nm-nav-arrow.nm-prev {
        left: -60px;
    }

    .nm-nav-arrow.nm-next {
        right: -60px;
    }

    @media (max-width: 768px) {
        .nm-nav-arrow.nm-prev {
            left: 10px;
        }

        .nm-nav-arrow.nm-next {
            right: 10px;
        }
    }

    .new-model-wrapper {
        padding-left: 0 !important;
    }

    .new-model-content {
        text-align: left !important;
        padding-left: 0 !important;
        align-items: flex-start !important;
    }

    /* Global Trending SSD Carousel */
    .products-grid-5 {
        display: flex;
        justify-content: flex-start !important;
        overflow-x: auto;
        gap: 20px;
        padding-top: 40px;
        /* Increased padding to prevent top clipping */
        padding-bottom: 20px;
        scrollbar-width: none;
        scroll-behavior: smooth;
    }

    .products-grid-5::-webkit-scrollbar {
        display: none;
    }

    .products-grid-5 .product-card-white {
        flex: 0 0 280px;
        /* Fixed width for desktop scrolling */
        min-width: 280px;
    }

    /* Console Image & Light Ray - Global Styles (Matches Mobile) */
    /* Console Section Global */
    .console-section {
        margin-top: 100px !important;
    }

    .console-image-wrapper {
        width: 100%;
        margin-top: 180px;
        display: flex;
        justify-content: center;
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        height: auto !important;
        overflow: visible !important;
        z-index: 2 !important;
    }

    .console-image-wrapper img {
        max-width: 600px !important;
        /* Restrict size on desktop (reduced) */
        height: auto;
        position: relative !important;
        z-index: 10 !important;
        transform: none !important;
    }

    .light-ray-container {
        position: absolute !important;
        top: 30% !important;
        /* Crown the controller */
        left: 50% !important;
        transform: translate(-50%, -50%) scale(0.6) !important;
        width: 600px !important;
        height: 600px !important;
        z-index: 1 !important;
        pointer-events: none;
        overflow: visible !important;
        display: block !important;
    }

    /* Mobile Categories Carousel */
    @media (max-width: 768px) {
        .categories-grid {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 10px;
            /* Space for scrollbar */
            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
        }

        .categories-grid::-webkit-scrollbar {
            height: 3px;
        }

        .categories-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .categories-grid::-webkit-scrollbar-thumb {
            background: #ff3e3e;
            border-radius: 10px;
        }

        .category-card {
            flex: 0 0 calc(50% - 15px);
            /* 2 items visible with gap */
            scroll-snap-align: start;
            margin-bottom: 0 !important;
        }

        /* Mobile Products Grid 5 (Trending SSD) */
        .products-grid-5 {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 20px;
            scrollbar-width: none;
        }

        .products-grid-5::-webkit-scrollbar {
            display: none;
        }

        .products-grid-5 .product-card-white {
            flex: 0 0 100%;
            /* 1 item visible */
            scroll-snap-align: center;
            margin-right: 0 !important;
        }

        /* New Model Section Reordering */
        .new-model-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-areas:
                "img img"
                "content content"
                "prev next";
            gap: 20px;
            padding-bottom: 40px;
            /* Space for arrows */
            padding-left: 0 !important;
        }

        .new-model-image {
            grid-area: img;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 0;
            width: 100%;
            aspect-ratio: 1 / 1;
            /* Force Square */
            overflow: hidden;
        }

        .new-model-content {
            grid-area: content;
            text-align: center !important;
            align-items: center !important;
            padding: 0 !important;
        }

        .nm-nav-arrow {
            position: static;
            transform: none;
            margin-top: 10px;
        }

        .nm-nav-arrow.nm-prev {
            grid-area: prev;
            justify-self: end;
            margin-right: 20px;
            left: auto;
            /* Reset */
        }

        .nm-nav-arrow.nm-next {
            grid-area: next;
            justify-self: start;
            margin-left: 20px;
            right: auto;
            /* Reset */
        }



        /* Mobile Trending RAM Carousel */
        .ram-grid {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 10px;
            /* Space for scrollbar */
            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
        }

        .ram-grid::-webkit-scrollbar {
            height: 3px;
            display: block;
            /* Ensure it is visible */
        }

        .ram-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .ram-grid::-webkit-scrollbar-thumb {
            background: #ff3e3e;
            border-radius: 10px;
        }

        .ram-grid .ram-card {
            flex: 0 0 100%;
            /* 1 item visible */
            scroll-snap-align: center;
            margin-right: 0 !important;
            margin-bottom: 0 !important;
        }

        /* Mobile All Segments Carousel */
        .segments-scroll {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 10px;
            /* Space for scrollbar */

            /* Balance Spacing (Negative Margins to negate parent padding) */
            width: calc(100% + 30px) !important;
            margin-left: -15px !important;
            margin-right: -15px !important;
            padding-left: 20px !important;
            padding-right: 20px !important;

            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
        }

        .segments-scroll::-webkit-scrollbar {
            height: 3px;
            display: block;
        }

        .segments-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .segments-scroll::-webkit-scrollbar-thumb {
            background: #ff3e3e;
            border-radius: 10px;
        }

        .segment-card {
            flex: 0 0 100%;
            /* 1 item visible */
            scroll-snap-align: center;
            margin-right: 0 !important;
            min-width: 100% !important;
            /* Override inline style */
        }

        /* Mobile Most Searched Carousel */
        .most-searched-grid {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 30px;
            /* Space for scrollbar */
            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
        }

        .most-searched-grid::-webkit-scrollbar {
            height: 3px;
            display: block;
        }

        .most-searched-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .most-searched-grid::-webkit-scrollbar-thumb {
            background: #ff3e3e;
            border-radius: 10px;
        }

        .most-searched-grid .ms-card {
            flex: 0 0 100%;
            /* 1 item visible */
            scroll-snap-align: center;
            margin-right: 0 !important;
            min-width: 100% !important;
        }

        /* Hide SSD Carousel Arrows on Mobile */
        .ex-ssd-carousel-wrapper .carousel-side-arrow {
            display: none !important;
        }

        /* Console Section Reordering */
        .console-container {
            display: flex !important;
            flex-direction: column !important;
        }

        .console-content {
            order: 1;
            /* Content First */
            text-align: center;
            margin-bottom: 20px;
            /* Space between text and image */
            align-items: center;
            width: 100%;
            position: relative !important;
            z-index: 20 !important;
            color: #fff !important;
            margin-top: 0 !important;
            /* Reset negative margin */
        }

        .console-content h2 {
            font-size: 32px;
            margin-bottom: 15px;
            position: relative !important;
            z-index: 21 !important;
            color: #fff !important;
        }

        .console-image-wrapper {
            order: 2 !important;
            /* Image Second */
            margin-top: 20px !important;
        }

        .light-ray-container {
            top: 40% !important;
            /* Adjust for mobile if needed */
            transform: translate(-50%, -50%) scale(0.4) !important;
        }

        /* Force Section Height & Fix Background */
        .console-section {
            height: auto !important;
            min-height: auto !important;
            padding-bottom: 100px !important;
            background-position: center !important;
            background-size: cover !important;
            background-repeat: no-repeat !important;
        }

        /* Move Hero CTA UP on Mobile */
        .hero-cta {
            position: absolute !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            bottom: 40px !important;
            /* Gap from dots */
            width: auto !important;
            display: flex !important;
            justify-content: center !important;
            z-index: 100 !important;
        }

        /* Mobile Exclusive SSD Carousel */
        .ex-ssd-grid {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 30px;
            /* Space for scrollbar */
            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
        }

        .ex-ssd-grid::-webkit-scrollbar {
            height: 3px;
            display: block;
        }

        .ex-ssd-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .ex-ssd-grid::-webkit-scrollbar-thumb {
            background: #ff3e3e;
            border-radius: 10px;
        }

        .ex-ssd-grid .ex-ssd-card {
            flex: 0 0 100%;
            /* 1 item visible */
            scroll-snap-align: center;
            margin-right: 0 !important;
            min-width: 100% !important;
        }

        /* Reduce CC Container Padding on Mobile */
        .cc-container {
            padding: 0 50px !important;
        }

        /* Why Storage Hub Mobile Improvements */
        .why-storage-hub-section .container {
            padding: 0 15px !important;
        }

        .why-storage-hub-section {
            padding: 40px 0 !important;
        }

        .wsh-container {
            padding: 30px 15px !important;
            flex-direction: column !important;
            min-height: auto !important;
            gap: 30px !important;
        }

        .wsh-content h2 {
            font-size: 26px !important;
            margin-bottom: 25px !important;
            text-align: center !important;
        }

        .wsh-features-list {
            gap: 25px !important;
        }

        .wsh-feature {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            gap: 12px !important;
        }

        .wsh-icon {
            width: 45px !important;
            height: 45px !important;
            margin-bottom: 5px;
        }

        .wsh-feature h6 {
            font-size: 18px !important;
            margin-bottom: 8px !important;
        }

        .wsh-video iframe {
            min-height: 200px !important;
            height: auto !important;
            aspect-ratio: 16 / 9;
        }
    }

    @media (max-width: 831px) and (min-width: 769px) {
        .why-storage-hub-section .container {
            padding: 0 20px !important;
        }

        .wsh-container {
            padding: 40px !important;
            flex-direction: column !important;
            min-height: auto !important;
            gap: 30px !important;
        }
    }

    /* Medium/Large Screen Fix - Prevent items from shifting left */
    @media (min-width: 769px) and (max-width: 1340px) {
        .products-section .container {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }

        /* SSD carousel items - align left */
        .products-grid-5 {
            padding-left: 10px;
            padding-right: 10px;
            justify-content: flex-start;
        }

        /* Center external SSD grid items */
        .external-ssd-grid {
            justify-items: center;
            justify-content: center;
        }

        /* Center RAM grid items and prevent overstretching */
        .ram-grid {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-start;
            overflow-x: auto;
        }

        .ram-grid .ram-card {
            flex: 1 1 240px;
            /* Allow cards to shrink slightly */
            min-width: 0px !important;
            /* Remove rigid min-width to prevent overflow */
            max-width: 280px;
        }

        /* Pendrive section */
        .pendrive-grid {
            justify-items: center;
            justify-content: center;
        }

        /* Most searched grid */
        .most-searched-grid {
            justify-items: center;
            justify-content: center;
        }
    }

    /* Responsive Grids for all sections using pagination */
    .ssd-paginated-grid, 
    .ram-paginated-grid, 
    .pd-paginated-grid, 
    .ex-ssd-paginated-grid, 
    .acc-paginated-grid, 
    .hd-paginated-grid {
        display: grid !important;
        grid-template-columns: repeat(5, 1fr) !important;
        gap: 20px !important;
    }

    @media (max-width: 1300px) {
        .ssd-paginated-grid, .ram-paginated-grid, .pd-paginated-grid, .ex-ssd-paginated-grid, .acc-paginated-grid, .hd-paginated-grid {
            grid-template-columns: repeat(4, 1fr) !important;
        }
    }

    @media (max-width: 1000px) {
        .ssd-paginated-grid, .ram-paginated-grid, .pd-paginated-grid, .ex-ssd-paginated-grid, .acc-paginated-grid, .hd-paginated-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }

    /* RAM Card Custom Styles */
    /* RAM Card Custom Styles */
    .ram-card {
        background-color: #1A1A1A;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        /* Prevent layout shift */
        border-radius: 12px;
        position: relative;
        /* Removed overflow: hidden so border can breathe */
    }

    /* Enlarge image when hovering (Match SSD behavior: Default Normal, Hover Zoom) */
    .ram-card .card-image img {
        transform: scale(1.0);
        transition: transform 0.3s ease;
    }

    .ram-card:hover .card-image img {
        transform: scale(1.1);
        /* Zoom IN */
    }

    /* Hover State for Card */
    .ram-card:hover {
        background-color: #000000;
        box-shadow: none !important;
        /* Ensure no glow */
        z-index: 10;
    }

    /* RAM Price Styling */
    .ram-card .product-price .original-price,
    .ram-card .product-price del,
    .ram-card .product-price del .woocommerce-Price-amount,
    .ram-card .product-price del bdi {
        color: #ffffff;
        margin-right: 12px;
        text-decoration: line-through;
        text-decoration-color: #e60000;
        text-decoration-thickness: 2px;
    }

    .ram-card .product-price .discounted-price,
    .ram-card .product-price {
        color: #FF5722;
        font-weight: 700;
    }

    /* Match Button Hover in RAM Card */
    .ram-card:hover .ssd-add-to-cart {
        background-color: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    .ram-card:hover .ssd-add-to-cart:hover {
        background-color: #f0f0f0;
    }

    /* Fix Slick Slider Clipping Top/Bottom Borders */
    .slick-list {
        padding: 4px 0 !important;
        margin: -4px 0 !important;
    }

    /* Fix Combined Smoke Section Clipping Card Borders on Hover */
    .combined-smoke-section,
    .bg-overlay-section,
    .products-section,
    .products-carousel,
    .products-grid,
    .ram-grid {
        overflow: visible !important;
    }

    /* Base Card Containers */
    .ex-ssd-card,
    .external-ssd-card {
        position: relative;
        /* Removed overflow: hidden */
        background-color: #1A1A1A;
        transition: background-color 0.3s ease;
        border: 2px solid transparent;
        border-radius: 12px;
    }

    .ex-ssd-card:hover,
    .external-ssd-card:hover {
        background-color: #000000;
    }

    /* Desktop Grid Layout for External SSD */
    .external-ssd-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    @media (max-width: 1200px) {
        .external-ssd-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    @media (max-width: 992px) {
        .external-ssd-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* Enlarge image when hovering */
    .external-ssd-card .card-img-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1;
        /* Square images */
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #111;
        /* Fallback bg */
        margin: 10px 0;
        /* Add some spacing if needed */
    }

    .external-ssd-card .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        /* Contain to show full product */
        transform: scale(1.0);
        transition: transform 0.3s ease;
    }

    .external-ssd-card:hover .card-img-wrapper img {
        transform: scale(1.1);
        /* Zoom IN */
    }

    /* Default Button Style for Ext SSD (Outline) */
    .external-ssd-card .add-to-cart-btn {
        width: 100%;
        background: transparent;
        border: 2px solid #333;
        color: #fff;
        padding: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        /* User Requested Typography */
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        /* SemiBold */
        font-size: 12px;
        line-height: 100%;
        letter-spacing: 0%;
        text-align: center;
        text-transform: uppercase;

        border-radius: 4px;
        transition: all 0.3s ease;
        cursor: pointer;
    }



    /* Ext SSD Button Hover - Targeting new button class */
    .external-ssd-card:hover .add-to-cart-btn {
        background-color: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    /* Ext SSD Price Styling */
    .external-ssd-card .product-price .original-price,
    .external-ssd-card .product-price del,
    .external-ssd-card .product-price del .woocommerce-Price-amount,
    .external-ssd-card .product-price del bdi {
        color: #ffffff;
        margin-right: 12px;
        text-decoration: line-through;
        text-decoration-color: #e60000;
        text-decoration-thickness: 2px;
    }

    .external-ssd-card .product-price .discounted-price,
    .external-ssd-card .product-price {
        color: #FF5722;
        font-weight: 700;
    }

    /* Ext SSD Button Hover */
    .external-ssd-card:hover .ssd-add-to-cart {
        background-color: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    .external-ssd-card:hover .ssd-add-to-cart:hover {
        background-color: #f0f0f0;
    }

    /* Mobile External SSD Carousel */
    @media (max-width: 768px) {
        .hero-sidebar {
            display: none !important;
        }

        .external-ssd-grid {
            display: flex !important;
            grid-template-columns: none !important;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 15px !important;
            padding-bottom: 10px;
            scrollbar-width: thin;
            scrollbar-color: #ff3e3e #f1f1f1;
            margin-bottom: 20px;
        }

        .external-ssd-grid .external-ssd-card {
            flex: 0 0 160px;
            /* Adjust width as needed */
            min-width: 160px;
        }
    }

    /* Trending SSD Card Hover Styles */
    .trending-ssd .product-card-white {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        /* Prevent layout shift */
        border-radius: 12px;
        position: relative;
    }

    /* Enlarge image when hovering (Default State: Normal) */
    .trending-ssd .product-card-white img {
        transform: scale(1.0);
        transition: transform 0.3s ease;
    }


    /* Reset image on hover */
    /* Zoom IN on hover */
    .trending-ssd .product-card-white:hover img {
        transform: scale(1.1);
    }

    .trending-ssd .product-card-white:hover {
        background-color: #0A0A0A;
        border-color: #ff3e3e;
        box-shadow: none !important;
        /* Ensure no glow */
        z-index: 10;
    }

    /* Fix visibility on hover (White Text/Icons) */
    .trending-ssd .product-card-white:hover .product-category,
    .trending-ssd .product-card-white:hover .action-btn,
    .trending-ssd .product-card-white:hover .action-btn svg,
    .trending-ssd .product-card-white:hover .card-actions button {
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.2);
        /* If buttons have borders */
    }

    /* Ensure SVG strokes/fills update if needed */
    .trending-ssd .product-card-white:hover .action-btn svg path {
        stroke: #ffffff;
    }

    /* Fix Header Clipping - Ensure Header is above Zoomed Image */
    .trending-ssd .product-card-white .card-header {
        position: relative;
        z-index: 20;
    }

    /* Price Gap and Color */
    .trending-ssd .product-price del,
    .trending-ssd .product-price del .woocommerce-Price-amount,
    .trending-ssd .product-price del bdi {
        margin-right: 12px;
        color: #ffffff;
        /* White crossed out price */
        text-decoration: line-through;
        text-decoration-color: #e60000;
        text-decoration-thickness: 2px;
    }

    .trending-ssd .product-price ins,
    .trending-ssd .product-price {
        color: #FF5722;
        /* Non-cross product color */
        font-weight: 700;
        text-decoration: none;
        /* Ensure no underline on ins */
    }

    /* New Add to Cart Button Styling */
    .ssd-add-to-cart {
        display: block;
        width: 100%;
        background-color: transparent;
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        text-align: center;
        padding: 12px 0;
        margin-top: 15px;
        border-radius: 4px;
        transition: all 0.3s ease;
        opacity: 1;
        /* Always visible */
        transform: none;
        pointer-events: auto;
        /* Typography Updates */
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        /* SemiBold */
        font-size: 12px;
        line-height: 100%;
        letter-spacing: 0%;
        text-transform: uppercase;
    }

    .trending-ssd .product-card-white:hover .ssd-add-to-cart {
        background-color: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    .trending-ssd .product-card-white:hover .ssd-add-to-cart:hover {
        background-color: #f0f0f0;
        /* Slight darken on direct button hover */
        color: #000000;
    }

    .categories-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, minmax(140px, 160px)) !important;
        justify-content: center !important;
        gap: 12px !important;
        margin: 20px 0 !important;
    }

    /* CATEGORY HOVER FIX */
    .categories-grid .category-card {
        overflow: visible !important;
        /* Allow text to show outside if needed */
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .categories-grid .category-card:hover .category-name {
        /* transform: translateY(-5px); REMOVED - Keep text stationary */
        color: #ff3e3e;
        /* Highlight color */
        z-index: 10;
        position: relative;
        /* Ensure background behind text if needed, or text shadow */
    }

    .categories-grid .category-card .category-image img {
        transition: transform 0.3s ease;
        display: block;
    }

    .categories-grid .category-card:hover .category-image img {
        transform: scale(1.05);
        /* Slight zoom on hover */
    }

    /* Brands Marquee */
    .brands-marquee-wrapper {
        overflow: hidden;
        width: 100%;
        padding: 20px 0;
        position: relative;
        background: #000;
    }

    .brands-marquee-inner {
        display: flex;
        animation: marquee-scroll 40s linear infinite;
        width: max-content;
    }

    .brands-marquee-inner:hover {
        animation-play-state: paused;
    }

    .brand-item {
        width: 210px !important;
        height: 60px !important;
        flex: 0 0 210px !important;
        min-width: 210px !important;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 0;
        box-sizing: border-box;
        position: relative;
        top: -0.39px;
        opacity: 1;
        border: 1px solid #333;
        background: #111;
        margin: 0 15px;
        border-radius: 6px !important;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .brand-item img {
        border-radius: 6px !important;
    }

    .brand-logo-text {
        font-size: 18px;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    @keyframes marquee-scroll {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    /* Responsive: 3 items on mobile */
    @media (max-width: 992px) {
        .brand-item {
            flex: 0 0 calc(100vw / 4);
            min-width: calc(100vw / 4);
        }
    }

    @media (max-width: 768px) {
        .brand-item {
            flex: 0 0 calc(100vw / 2);
            min-width: calc(100vw / 2);
        }
    }

    .trending-pendrive-section .section-title h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 24px;
        line-height: 38.4px;
        letter-spacing: 0%;
        vertical-align: middle;
        color: #FFFFFF;
        leading-trim: none;
    }

    .hard-drive-section .ex-ssd-card {
        border: 2px solid #FFFFFF1A !important;
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Service Features Full Width */
    .service-features-full-width {
        width: 100%;
        height: 113px;
        background: #000000;
        border-top: 1px solid #222222;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .features-inner {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        width: 100%;
    }

    .features-content {
        display: flex;
        align-items: center;
        gap: 80px;
        z-index: 2;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 15px;
        color: #FFFFFF;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 22.4px;
        letter-spacing: 0.5px;
    }

    .feature-icon svg {
        display: block;
    }

    .icon-blue {
        color: #3b82f6;
    }

    .icon-red {
        color: #ef4444;
    }

    .features-divider-line {
        flex: 1;
        height: 1px;
        border-top: 1px dashed #333;
        opacity: 0.5;
    }

    .new-model-image img {

        width: 100%;

        max-width: 450px;

        height: auto;

        display: block;

        margin: auto;

    }

    /* Mobile Search Box */
    .mobile-search-container {
        display: none;
        padding: 15px 20px;
        background: #000;
    }

    .mobile-search-form {
        display: flex;
        align-items: center;
        background: #111;
        border: 1px solid #e60000;
        border-radius: 8px;
        overflow: hidden;
        height: 48px;
        width: 100%;
    }

    .mobile-search-field {
        flex: 1;
        padding: 0 15px;
        background: transparent;
        border: none;
        color: #fff;
        font-size: 16px;
        outline: none;
        height: 100%;
    }

    .mobile-search-field::placeholder {
        color: #888;
    }

    .mobile-search-submit {
        background: #e60000;
        border: none;
        color: #fff;
        width: 48px;
        height: 48px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.3s;
    }

    .mobile-search-submit:hover {
        background: #cc0000;
    }

    @media (max-width: 768px) {
        .mobile-search-container {
            display: block;
        }
    }

    /* Hero Sidebar and Promo Cards Layout */
    .hero-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .hero-main {
        position: relative;
        overflow: hidden;
    }

    .hero-slide {
        position: relative;
        display: none;
        width: 100%;
        height: 100%;
    }

    .hero-slide.active {
        display: block;
    }

    .promo-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #000;
        /* Fallback background */
        height: 100%;
    }

    .promo-image {
        width: 100%;
        height: 100%;
    }

    .promo-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .promo-card .btn-shop-now-small {
        position: absolute;
        bottom: 20px;
        right: 20px;
        /* Align to bottom right */
        z-index: 10;
    }

    /* Main Hero CTA positioning - Ensuring bottom right */
    .hero-cta {
        position: absolute;
        bottom: 40px;
        right: 40px;
        z-index: 20;
    }

    /* Shop Now Buttons Sizing */
    .btn-shop-now {
        padding: 14px 28px;
        font-size: 14px;
        font-weight: 700;
    }

    .btn-shop-now-small {
        padding: 10px 20px;
    }
</style>
<!-- Mobile Search Box (Visible only on mobile) -->
<div class="mobile-search-container">
    <form role="search" method="get" class="mobile-search-form" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" class="mobile-search-field" placeholder="Search for products..."
            value="<?php echo get_search_query(); ?>" name="s" />
        <input type="hidden" name="post_type" value="product" />
        <button type="submit" class="mobile-search-submit" aria-label="Search">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </form>
</div>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-container">
        <!-- Main Hero Slider Area -->
        <div class="hero-main">
            <div class="hero-slider">

                <?php for ($i = 1; $i <= 6; $i++):
                    $img = get_theme_mod("hero_slide_img_$i");
                    $link = get_theme_mod("hero_slide_link_$i");
                    if (!$img)
                        continue;
                    ?>

                    <div class="hero-slide <?php echo $i == 1 ? 'active' : ''; ?>">
                        <div class="hero-background">
                            <img src="<?php echo esc_url($img); ?>" class="hero-bg-image">
                            <div class="hero-overlay"></div>
                        </div>

                        <div class="hero-cta">
                            <a href="<?php echo esc_url($link); ?>" class="btn-shop-now">
                                SHOP NOW →
                            </a>
                        </div>
                    </div>

                    <?php
                endfor; ?>

            </div>

            <!-- Slider Dots -->
            <div class="slider-dots">
                <?php for ($i = 1; $i <= 6; $i++):
                    if (!get_theme_mod("hero_slide_img_$i"))
                        continue;
                    ?>
                    <span class="dot <?php echo $i == 1 ? 'active' : ''; ?>"
                        onclick="currentSlide(<?php echo $i; ?>)"></span>
                    <?php
                endfor; ?>
            </div>
        </div>

        <!-- Right Side Product Cards -->

        <div class="hero-sidebar">

            <?php for ($i = 1; $i <= 2; $i++):
                $img = get_theme_mod("hero_promo_img_$i");
                $link = get_theme_mod("hero_promo_link_$i");
                if (!$img)
                    continue;
                ?>

                <div class="promo-card">
                    <div class="promo-image">
                        <img src="<?php echo esc_url($img); ?>">
                    </div>

                    <a href="<?php echo esc_url($link); ?>" class="btn-shop-now-small">
                        SHOP NOW →
                    </a>
                </div>

                <?php
            endfor; ?>

        </div>

    </div>
</section>

<!-- Our Top Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="categories-title">◇ Our Top Categories ◇</h2>
        <div class="categories-grid">
            <?php
            $uncategorized = get_term_by('slug', 'uncategorized', 'product_cat');
            $args = array(

                'taxonomy' => 'product_cat',

                'include' => array(
                    32, // RAM
                    33, // SSD
                    35, // External SSD
                    34, // HDD
                    36, // PENDRIVE
                    37, // ACCESORIES
                    15 // GAMING
                ),

                'orderby' => 'include',

                'hide_empty' => false

            );

            $product_categories = get_terms($args);

            if (!empty($product_categories) && !is_wp_error($product_categories)):
                foreach ($product_categories as $category):

                    // Get category thumbnail
                    $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                    $image_url = $thumbnail_id
                        ? wp_get_attachment_url($thumbnail_id)
                        : get_template_directory_uri() . '/assets/images/category-placeholder.png';
                    //echo esc_url( get_term_link( $category ) );
                    ?>
                    <a href="<?php echo esc_url(get_term_link($category)); ?>" class="category-card">
                        <div class="category-image">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category->name); ?>" />
                        </div>
                        <span class="category-name"><?php echo esc_html($category->name); ?></span>
                    </a>
                    <?php
                endforeach;
            endif;
            ?>
        </div>

        <div class="view-all-categories">
            <a href="<?php echo site_url('/all-categories'); ?>" class="special-deal">
                View All Categories →
            </a>
        </div>

    </div>
</section>

<!---  Mobile view --->
<style>
    .mobile-categories-section {
        display: none;
        background: radial-gradient(circle at 50% 50%, #aa0000 0%, #000000 80%);
        padding: 20px 0 30px 0;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .mobile-categories-section {
            display: block;
        }

        /* Hide the Desktop Categories Section on Mobile */
        .categories-section {
            display: none !important;
        }

        .mobile-cat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px 15px 20px;
        }

        .mobile-cat-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            color: #fff;
            margin: 0;
            font-weight: 500;
        }

        .mobile-cat-header .see-all {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #fff;
            text-decoration: none;
        }

        .mobile-cat-grid {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 0;
            /* Removing gap to control width precisely via padding/width */
            padding: 0 10px;
            scrollbar-width: none;
            /* Hide scrollbar */
            -ms-overflow-style: none;
        }

        .mobile-cat-grid::-webkit-scrollbar {
            display: none;
        }

        .mobile-cat-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            text-decoration: none;
            /* Show four: 100% / 4 = 25% */
            flex: 0 0 25%;
            width: 25%;
            scroll-snap-align: center;
            position: relative;
        }

        .mobile-cat-img-box {
            /* User Specified Dimensions & Postion */
            width: 65.74px;
            height: 65.74px;

            /* Positioning from user request */
            position: relative;
            top: 5.14px;
            left: 11.3px;
            /* Shifting info visual alignment */

            border: 1px solid #ff0000;
            /* Border Width 1px */
            opacity: 1;
            /* rotate: 0deg; // Default */

            background: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
            /* Space for text below */
        }

        .mobile-cat-img-box img {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
        }

        .mobile-cat-name {
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-align: center;
            line-height: 1.2;
            text-transform: uppercase;

            /* Ensure text flows correctly below the shifted box */
            margin-top: 5px;
            padding-left: 11.3px;
            /* Match the left shift visually */
        }
    }
</style>

<section class="mobile-categories-section">
    <div class="mobile-cat-header">
        <h2>Categories</h2>
        <a href="<?php echo site_url('/all-categories'); ?>" class="see-all">See all</a>
    </div>

    <div class="mobile-cat-grid">
        <?php
        $uncategorized = get_term_by('slug', 'uncategorized', 'product_cat');
        $mobile_cat_args = array(
            'taxonomy' => 'product_cat',
            'orderby' => 'name',
            'order' => 'ASC',
            'hide_empty' => false,
            'parent' => 0,
            'number' => 10,
            'exclude' => $uncategorized ? array($uncategorized->term_id) : [],
        );

        $mobile_categories = get_terms($mobile_cat_args);

        if (!empty($mobile_categories) && !is_wp_error($mobile_categories)):
            foreach ($mobile_categories as $m_cat):
                $thumb_id = get_term_meta($m_cat->term_id, 'thumbnail_id', true);
                $m_img_url = $thumb_id ? wp_get_attachment_url($thumb_id) : get_template_directory_uri() . '/assets/images/category-placeholder.png';
                ?>
        <a href="<?php echo esc_url(get_term_link($m_cat)); ?>" class="mobile-cat-card">
            <div class="mobile-cat-img-box">
                <img src="<?php echo esc_url($m_img_url); ?>" alt="<?php echo esc_attr($m_cat->name); ?>" />
            </div>
            <span class="mobile-cat-name">
                <?php echo esc_html($m_cat->name); ?>
            </span>
        </a>
        <?php
            endforeach;
        endif;
        ?>
    </div>
</section>

<!-- Trending SSD Section -->
<section class="products-section trending-ssd bg-overlay-section ">
    <div class="container">
        <?php
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 30,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => 33, // SSD Category ID
                ),
            ),
        );
        $query = new WP_Query($args);
        if ($query->have_posts()):
            ?>
            <div class="section-header" style="position: relative;">
                <div class="section-title">
                    <span class="title-dot red-dot"></span>
                    <h2>Trending SSD</h2>
                </div>
                <div class="section-nav" style="display: flex; gap: 10px; position: absolute; top: 0; right: 0;">
                    <button class="nav-arrow nav-prev ssd-prev-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18L9 12L15 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button class="nav-arrow nav-next ssd-next-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18L15 12L9 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="products-carousel">
                <div class="products-grid ram-grid ssd-paginated-grid">
                    <?php while ($query->have_posts()):
                        $query->the_post();
                        global $product; ?>
                        <div class="product-card ram-card hover-card ssd-item">
                            <a href="javascript:void(0)"
                                class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                                data-product-id="<?php echo get_the_ID(); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                    </path>
                                </svg>
                            </a>
                            <a href="<?php the_permalink(); ?>">
                                <div class="card-image"><?php echo $product->get_image(); ?></div>
                            </a>
                            <div class="card-info">
                                <a href="<?php the_permalink(); ?>">
                                    <h3 class="product-title"><?php the_title(); ?></h3>
                                </a>
                                <div class="product-price">
                                    <?php if ($product->is_on_sale()): ?>
                                        <span class="original-price"><?php echo wc_price($product->get_regular_price()); ?></span>
                                        <span class="discounted-price"><?php echo wc_price($product->get_sale_price()); ?></span>
                                    <?php else: ?>
                                        <span class="discounted-price"><?php echo $product->get_price_html(); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php
                                    global $product;
                                                
                                    if ( $product->is_in_stock() ) {
                                                
                                    echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                                
                                    } else {
                                                
                                    echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                                
                                    }
                                ?>
                                <div class="product-rating"><?php echo wc_get_rating_html($product->get_average_rating()); ?>
                                </div>
                            </div>
                            <a href="javascript:void(0)" data-quantity="1" class="ssd-add-to-cart cart-btn ajax-add-to-cart"
                                data-product_id="<?php echo get_the_ID(); ?>" aria-label="Add to cart">ADD TO CART</a>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="section-footer">
            <?php $ssd_term = get_term_by('slug', 'ssd', 'product_cat'); ?>
            <a href="<?php echo esc_url(get_term_link($ssd_term)); ?>" class="more-link special-deal">More products</a>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        /* GLOBAL MOBILE CARD STYLES */

        /* 1. Grids - 2 Column Grid (overrides the flex carousel from the first style block) */
        .ssd-paginated-grid,
        .ram-paginated-grid,
        .pd-paginated-grid,
        .ex-ssd-paginated-grid,
        .acc-paginated-grid,
        .hd-paginated-grid,
        .ram-grid,
        .external-ssd-grid,
        .pendrive-grid-wrapper {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            grid-auto-rows: 1fr !important; /* ALL rows same height as first row */
            gap: 10px !important;
            padding: 0 5px;
            width: 100% !important;
            box-sizing: border-box !important;
            overflow: visible !important;
            /* Reset flex carousel properties from first style block */
            overflow-x: visible !important;
            scroll-snap-type: none !important;
            flex-wrap: unset !important;
        }

        /* 2. Cards - Uniform size, overflow hidden to clip any extra content */
        .ram-card,
        .ex-ssd-card,
        .external-ssd-card,
        .pendrive-new-card {
            width: 100% !important;
            margin: 0 !important;
            background-color: #000000 !important;
            border: 2px solid #ff0000 !important;
            border-radius: 12px !important;
            padding: 6px !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            align-items: center !important;
            height: 100% !important; /* Fill the grid row height (1fr) */
            overflow: hidden !important; /* Clip any overflowing content */
            position: relative;
            /* Reset flex carousel properties from first style block */
            flex: unset !important;
            min-width: 0 !important;
            scroll-snap-align: unset !important;
        }

        /* 3. Images */
        .ram-card .card-image img,
        .external-ssd-card .card-img-wrapper img,
        .pendrive-new-card .pd-img-wrap img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto !important;
        }

        .ram-card .card-image,
        .external-ssd-card .card-img-wrapper,
        .pendrive-new-card .pd-img-wrap {
            margin-top: 5px;
            margin-bottom: 4px;
            width: 100% !important;
            height: 90px !important; /* Fixed image height */
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            overflow: hidden !important;
        }

        /* Force the <a> inside image containers to center content */
        .pendrive-new-card .pd-img-wrap a,
        .ram-card .card-image a,
        .external-ssd-card .card-img-wrapper a {
            width: 100% !important;
            height: 100% !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
        }

        /* 4. Wishlist Icon - Top Right */
        .ram-card .wishlist-btn,
        .external-ssd-card .wishlist-btn,
        .pendrive-new-card .wishlist-btn {
            position: absolute !important;
            top: 5px !important;
            right: 5px !important;
            background: transparent !important;
            border: 1px solid #fff !important;
            border-radius: 50% !important;
            width: 24px !important;
            height: 24px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 10 !important;
            padding: 0 !important;
        }

        .ram-card .wishlist-btn svg,
        .external-ssd-card .wishlist-btn svg,
        .pendrive-new-card .wishlist-btn svg {
            width: 14px !important;
            height: 14px !important;
            color: #fff !important;
        }

        /* Hide Small Cart Icon in Header (Ext SSD / Pendrive) */
        .external-ssd-card .card-icons .cart-btn {
            display: none !important;
        }

        /* 4.5 Card Info Wrapper */
        .ram-card .card-info,
        .external-ssd-card .card-info,
        .pendrive-new-card .card-info {
            width: 100% !important;
            padding: 0 4px !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            flex-grow: 1 !important;
            overflow: hidden !important; /* Clip long titles/prices */
        }

        /* 5. Typography - Fixed height title so cards stay uniform */
        .ram-card .product-title,
        .external-ssd-card .ssd-title,
        .pendrive-new-card .pd-title {
            color: #ffffff !important;
            font-size: 10px !important;
            line-height: 1.2 !important;
            text-align: left !important;
            margin-bottom: 2px !important;
            height: 24px !important; /* Fixed 2-line height */
            overflow: hidden !important;
            width: 100% !important;
        }

        .external-ssd-card .ssd-title a,
        .pendrive-new-card .pd-title a {
            color: #ffffff !important;
            text-decoration: none !important;
        }

        /* 6. Prices Container */
        .ram-card .product-price,
        .external-ssd-card .ssd-price,
        .pendrive-new-card .ssd-price {
            text-align: left !important;
            display: flex !important;
            flex-direction: column-reverse !important;
            gap: 0px !important;
            margin-bottom: 2px !important;
            width: 100% !important;
        }

        /* Normal Column for Ext SSD & Pendrive (Sale first in HTML -> needs to be Top) */
        .external-ssd-card .ssd-price,
        .pendrive-new-card .ssd-price {
            flex-direction: column !important;
        }

        /* Price Colors */
        /* Green (Sale) */
        .ram-card .discounted-price,
        .external-ssd-card .ssd-price .woocommerce-Price-amount:not(del .woocommerce-Price-amount),
        .pendrive-new-card .ssd-price .woocommerce-Price-amount:not(del .woocommerce-Price-amount) {
            color: #00ff00 !important;
            text-decoration: none !important;
            font-weight: bold;
            font-size: 11px !important;
            line-height: 1.2 !important;
        }

        /* Red (Regular/Crossed) */
        .ram-card .original-price,
        .external-ssd-card .ssd-price del,
        .pendrive-new-card .ssd-price del {
            color: #ff0000 !important;
            text-decoration: line-through !important;
            font-size: 10px !important;
            opacity: 1 !important;
            line-height: 1.2 !important;
        }

        /* Stock status - compact */
        .ram-card .product-stock,
        .external-ssd-card .product-stock,
        .pendrive-new-card .product-stock {
            font-size: 10px !important;
            margin-bottom: 2px !important;
        }

        /* Rating - compact */
        .ram-card .product-rating,
        .external-ssd-card .product-rating,
        .pendrive-new-card .product-rating {
            font-size: 10px !important;
            margin-bottom: 2px !important;
        }

        /* 7. Buttons (Full Width Gradient) */
        .ram-card .ssd-add-to-cart,
        .external-ssd-card .ssd-add-to-cart {
            background: radial-gradient(50% 194.05% at 50% 50%, #000000 0%, #666666 100%) !important;
            border: 2px solid #ff0000 !important;
            border-radius: 12px !important;
            color: #ffffff !important;
            width: 100% !important;
            display: block !important;
            text-align: center !important;
            padding: 5px 0 !important;
            margin-top: auto !important; /* Push button to bottom */
            font-weight: 600 !important;
            font-size: 10px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        /* Hide Carousel Arrows on Mobile */
        .trending-ssd .carousel-arrow,
        .carousel-nav,
        .nm-nav-arrow {
            display: none !important;
        }

        /* NEW MODEL SECTION - Reordered: Text -> Image -> Button -> Dots */
        .new-model-slide.active-slide {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            justify-content: center !important;
            padding-bottom: 20px !important;
        }

        /* Unwrap content wrapper so children can be reordered with image */
        .new-model-content {
            display: contents !important;
        }

        /* 1. TEXT ELEMENTS (Top) */
        .nm-title {
            order: 1 !important;
        }

        .nm-subtitle {
            order: 2 !important;
        }

        .nm-price-wrapper {
            order: 3 !important;
        }

        /* 2. IMAGE (Middle) */
        .new-model-image {
            width: 100% !important;
            order: 4 !important;
            /* Visual Position 2 */
            display: flex !important;
            justify-content: center !important;
            margin: 20px 0 !important;
            /* Space above and below */
        }

        .new-model-image img {
            max-width: 90% !important;
            height: auto !important;
        }

        /* 3. BUTTON (Below Image) */
        .btn-console-shop {
            order: 5 !important;
            margin-top: 10px !important;
        }

        /* 4. DOTS (Bottom) */
        .nm-dots {
            order: 6 !important;
            margin-top: 15px !important;
            display: flex !important;
            justify-content: center !important;
            width: 100% !important;
        }
    }

    /* Simple slide logic */
    .new-model-slide {
        display: none;
        /* Hidden by default */
        width: 100%;
        justify-content: space-between;
        /* Match previous flex */
        align-items: center;
        gap: 20px;
        /* Adjust as needed */
    }

    .new-model-slide.active-slide {
        display: flex;
        /* Show active slide */
    }

    /* Ensure wrapper doesn't break flex layout of arrows */
    .new-model-wrapper {
        position: relative;
        /* Arrows are likely absolute */
    }

    /* Specific price styling for consistency */
    .nm-price del,
    .original-price-text {
        color: red;
        text-decoration: line-through;
        font-size: 0.8em;
        margin-right: 8px;
        text-decoration-color: red;
    }

    .nm-price ins,
    .current-price-text {
        text-decoration: none;
        color: inherit;
    }

    /* Fog Animation for Sections */
    @keyframes fogFlowSection {
        0% {
            background-position: center top, 0 0;
        }

        100% {
            background-position: center top, -200% 0;
        }
    }
</style>

<style>
    @media (max-width: 768px) {

        .new-model-section,
        .console-section,
        .brands-marquee-wrapper {
            display: none !important;
        }
    }
</style>
<!-- New Model Section with Static HTML Slides -->
<section class="new-model-section">
    <div class="container">
        <div class="new-model-wrapper">
            <?php for ($i = 1; $i <= 3; $i++):
                $product_id = get_theme_mod("nm_product_$i");

                if (!$product_id)
                    continue;

                $product = wc_get_product($product_id);

                $image = get_the_post_thumbnail_url($product_id, 'full');

                if (!$image) {

                    $gallery = $product->get_gallery_image_ids();

                    $image = wp_get_attachment_image_url($gallery[0], 'full');

                }

                $terms = get_the_terms($product_id, 'product_cat');

                $category_name = $terms && !is_wp_error($terms) ? $terms[0]->name : '';

                ?>
                <!-- Slide -->
                <div class="new-model-slide <?php if ($i == 1)
                    echo 'active-slide'; ?>" data-slide="<?php echo $i - 1; ?>">
                    <div class="new-model-content">
                        <h2 class="nm-title">
                            <?php echo esc_html($product->get_name()); ?>
                        </h2>
                        <p class="nm-subtitle">
                            <?php echo esc_html($category_name); ?>
                        </p>
                        <div class="nm-price-wrapper">
                            <span class="nm-starting">STARTING AT</span>
                            <span class="nm-price">
                                <?php echo $product->get_price_html(); ?>
                            </span>
                        </div>
                        <a href="<?php echo get_permalink($product_id); ?>" class="btn-console-shop">
                            SHOP NOW
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="nm-dots">
                            <span class="dot <?php echo ($i == 1) ? 'active' : ''; ?>"></span>
                            <span class="dot <?php echo ($i == 2) ? 'active' : ''; ?>"></span>
                            <span class="dot <?php echo ($i == 3) ? 'active' : ''; ?>"></span>
                        </div>
                    </div>
                    <!-- SINGLE IMAGE -->
                    <div class="new-model-image">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($product->get_name()); ?>"
                            class="ssd-img">
                    </div>
                </div>
                <?php
            endfor; ?>
            <!-- Navigation -->
            <!-- Navigation Arrows (Shared) -->
            <div class="nm-nav-arrow nm-prev">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </div>
            <div class="nm-nav-arrow nm-next">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Trending RAM Section -->
<div class="combined-smoke-section">
    <div class="container" style="position: relative; z-index: 2">
        <?php
        $args = array('post_type' => 'product', 'posts_per_page' => 30, 'tax_query' => array(array('taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => 32)));
        $ram_products = new WP_Query($args);
        if ($ram_products->have_posts()):
            ?>
            <div class="section-header" style="position: relative;">
                <div class="section-title"><span class="title-dot red-dot"></span>
                    <h2>Trending RAM</h2>
                </div>
                <div class="section-nav" style="display: flex; gap: 10px; position: absolute; top: 0; right: 0;">
                    <button class="nav-arrow ram-prev-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18L9 12L15 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button class="nav-arrow ram-next-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18L15 12L9 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="products-grid ram-grid ram-paginated-grid">
                <?php while ($ram_products->have_posts()):
                    $ram_products->the_post();
                    global $product; ?>
                    <div class="product-card ram-card hover-card ram-item">
                        <a href="javascript:void(0)"
                            class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                            data-product-id="<?php echo get_the_ID(); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                </path>
                            </svg>
                        </a>
                        <a href="<?php the_permalink(); ?>">
                            <div class="card-image"><?php echo $product->get_image(); ?></div>
                        </a>
                        <div class="card-info">
                            <a href="<?php the_permalink(); ?>">
                                <h3 class="product-title"><?php the_title(); ?></h3>
                            </a>
                            <div class="product-price">
                                <?php if ($product->is_on_sale()): ?>
                                    <span class="original-price"><?php echo wc_price($product->get_regular_price()); ?></span>
                                    <span class="discounted-price"><?php echo wc_price($product->get_sale_price()); ?></span>
                                <?php else: ?><span class="discounted-price"><?php echo $product->get_price_html(); ?></span><?php endif; ?>
                            </div>
                            <?php
                                global $product;
                                            
                                if ( $product->is_in_stock() ) {
                                            
                                echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                            
                                } else {
                                            
                                echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                            
                                }
                            ?>
                            <div class="product-rating"><?php echo wc_get_rating_html($product->get_average_rating()); ?></div>
                        </div>
                        <a href="javascript:void(0)" data-quantity="1" class="ssd-add-to-cart cart-btn ajax-add-to-cart"
                            data-product_id="<?php echo get_the_ID(); ?>" aria-label="Add to cart">ADD TO CART</a>
                    </div>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>
        <div class="section-footer" style="margin-left: auto">
            <?php $ram_term = get_term_by('slug', 'ram', 'product_cat'); ?>
            <a href="<?php echo esc_url(get_term_link($ram_term)); ?>" class="more-link special-deal">More products</a>
        </div>
    </div>
</div>

<!--<----  Externall ssd --->

<!-- Trending Pendrive Section -->
<section class="products-section trending-pendrive-section">
    <div class="container">
        <?php
        $args = array('post_type' => 'product', 'posts_per_page' => 30, 'tax_query' => array(array('taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => 36)));
        $pd_products = new WP_Query($args);
        if ($pd_products->have_posts()):
            ?>
            <div class="section-header" style="position: relative;">
                <div class="section-title"><span class="title-dot red-dot"></span>
                    <h2>Trending Pendrive</h2>
                </div>
                <div class="section-nav" style="display: flex; gap: 10px; position: absolute; top: 0; right: 0;">
                    <button class="nav-arrow pd-prev-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18L9 12L15 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button class="nav-arrow pd-next-btn"
                        style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18L15 12L9 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="pendrive-carousel-container" style="display: block;">
                <div class="pendrive-grid-wrapper ram-grid pd-paginated-grid">
                    <?php while ($pd_products->have_posts()):
                        $pd_products->the_post();
                        global $product; ?>
                        <div class="product-card ram-card hover-card pd-item">
                            <a href="javascript:void(0)"
                                class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                                data-product-id="<?php echo get_the_ID(); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                    </path>
                                </svg>
                            </a>
                            <a href="<?php the_permalink(); ?>">
                                <div class="card-image"><?php echo $product->get_image(); ?></div>
                            </a>
                            <div class="card-info">
                                <a href="<?php the_permalink(); ?>">
                                    <h3 class="product-title"><?php the_title(); ?></h3>
                                </a>
                                <!-- price -->
                                <p class="price" style="text-decoration: none !important;">
                            
                                    <?php if ( $product->is_type('variable') ) : ?>
                                    
                                        <?php
                                        $min_price = $product->get_variation_price('min', true);
                                        $max_price = $product->get_variation_price('max', true);
                                        ?>
                                    
                                        <span style="color:#ffffff; font-weight:bold;">
                                            ₹<?php echo wc_format_localized_price($min_price); ?>
                                            <?php if($min_price != $max_price): ?>
                                                - ₹<?php echo wc_format_localized_price($max_price); ?>
                                            <?php endif; ?>
                                        </span>
                                    
                                    <?php else : ?>
                                    
                                        <?php if ($product->is_on_sale()) : ?>
                                    
                                            <span style="color:#FFD900; text-decoration: line-through; margin-right:8px;">
                                                ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                            </span>
                                    
                                            <span style="color:#ffffff; font-weight:bold;">
                                                ₹<?php echo wc_format_localized_price($product->get_sale_price()); ?>
                                            </span>
                                    
                                        <?php else : ?>
                                    
                                            <span style="color:#ffffff; font-weight:bold;">
                                                ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                            </span>
                                    
                                        <?php endif; ?>
                                    
                                    <?php endif; ?>
                                    
                                </p>
                                <!-- price -->
                                <?php
                                    global $product;
                                                
                                    if ( $product->is_in_stock() ) {
                                                
                                    echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                                
                                    } else {
                                                
                                    echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                                
                                    }
                                ?>
                                <div class="product-rating"><?php echo wc_get_rating_html($product->get_average_rating()); ?>
                                </div>
                            </div>
                            <a href="javascript:void(0)" data-quantity="1" class="ssd-add-to-cart cart-btn ajax-add-to-cart"
                                data-product_id="<?php echo get_the_ID(); ?>" aria-label="Add to cart">ADD TO CART</a>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
                <div class="section-footer" style="margin-left: auto">
                    <?php $pd_term = get_term(36, 'product_cat'); ?>
                    <a href="<?php echo esc_url(get_term_link($pd_term)); ?>" class="more-link special-deal">More
                        products</a>
                </div>
            <?php endif; ?>
        </div>
</section>

<!-- ACCESSORIES Section -->
<section class="products-section accessories-section">
    <div class="container" style="position: relative; z-index: 2">
        <div class="section-header" style="position: relative;">
            <div class="section-title">
                <span class="title-dot red-dot"></span>
                <h2>ACCESSORIES</h2>
            </div>

            <!-- Navigation Arrows -->
            <div class="section-nav" style="display: flex; gap: 10px; position: absolute; top: 0; right: 0;">
                <button class="nav-arrow acc-prev-btn"
                    style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18L9 12L15 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button class="nav-arrow acc-next-btn"
                    style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18L15 12L9 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="products-grid ram-grid acc-paginated-grid">

            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 30,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => 'accessories',
                    ),
                ),
            );

            $accessories_products = new WP_Query($args);

            if ($accessories_products->have_posts()):
                while ($accessories_products->have_posts()):
                    $accessories_products->the_post();
                    global $product;
                    ?>

                    <div class="product-card ram-card hover-card acc-item">

                        <!-- Wishlist -->
                        <a href="javascript:void(0)"
                            class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                            data-product-id="<?php echo get_the_ID(); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                                                 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
                                                 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </a>
                        <!-- Image -->
                        <a href="<?php the_permalink(); ?>">
                            <div class="card-image">
                                <?php echo $product->get_image(); ?>
                            </div>
                        </a>

                        <!-- Info -->
                        <div class="card-info">
                            <a href="<?php the_permalink(); ?>">
                                <h3 class="product-title">
                                    <?php the_title(); ?>
                                </h3>
                            </a>

                            <!-- price -->
                            <p class="price" style="text-decoration: none !important;">
                        
                                <?php if ( $product->is_type('variable') ) : ?>
                                
                                    <?php
                                    $min_price = $product->get_variation_price('min', true);
                                    $max_price = $product->get_variation_price('max', true);
                                    ?>
                                
                                    <span style="color:#ffffff; font-weight:bold;">
                                        ₹<?php echo wc_format_localized_price($min_price); ?>
                                        <?php if($min_price != $max_price): ?>
                                            - ₹<?php echo wc_format_localized_price($max_price); ?>
                                        <?php endif; ?>
                                    </span>
                                
                                <?php else : ?>
                                
                                    <?php if ($product->is_on_sale()) : ?>
                                
                                        <span style="color:#FFD900; text-decoration: line-through; margin-right:8px;">
                                            ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                        </span>
                                
                                        <span style="color:#ffffff; font-weight:bold;">
                                            ₹<?php echo wc_format_localized_price($product->get_sale_price()); ?>
                                        </span>
                                
                                    <?php else : ?>
                                
                                        <span style="color:#ffffff; font-weight:bold;">
                                            ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                        </span>
                                
                                    <?php endif; ?>
                                
                                <?php endif; ?>
                                
                            </p>
                            <!-- price -->
                            
                            <?php
                                global $product;
                                            
                                if ( $product->is_in_stock() ) {
                                            
                                echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                            
                                } else {
                                            
                                echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                            
                                }
                            ?>

                            <!-- Rating -->
                            <div class="product-rating">
                                <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                            </div>
                        </div>

                        <!-- Add to Cart -->
                        <a href="javascript:void(0)" data-quantity="1" class="ssd-add-to-cart cart-btn ajax-add-to-cart"
                            data-product_id="<?php echo get_the_ID(); ?>" aria-label="Add to cart" rel="nofollow">
                            ADD TO CART
                        </a>
                    </div>

                    <?php
                endwhile;
                wp_reset_postdata();
            endif; ?>

        </div>

        <!-- More Link -->
        <div class="section-footer">
            <?php
            $acc_term = get_term_by('slug', 'accessories', 'product_cat');
            if ($acc_term && !is_wp_error($acc_term)):
                $acc_link = get_term_link($acc_term);
                if (!is_wp_error($acc_link)):
                    ?>
                    <a href="<?php echo esc_url($acc_link); ?>" class="more-link special-deal">
                        More products
                    </a>
                    <?php
                endif;
            endif;
            ?>
        </div>
    </div>
    </div>
</section>
</div>

<!-- HARD DRIVE SECTION -->
<section class="products-section hard-drive-section bg-overlay-section ">
    <div class="container" style="position: relative; z-index: 2">
        <div class="section-header" style="position: relative;">
            <div class="section-title">
                <span class="title-dot red-dot"></span>
                <h2>HARD DRIVE</h2>
            </div>

            <div class="section-nav" style="display: flex; gap: 10px; position: absolute; top: 0; right: 0;">
                <button class="nav-arrow hd-prev-btn"
                    style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18L9 12L15 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button class="nav-arrow hd-next-btn"
                    style="background: transparent; border: 1px solid #ddd; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18L15 12L9 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="products-grid ram-grid hd-paginated-grid">

            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 30,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => 'hard-drive',
                    ),
                ),
            );

            $hard_drive_products = new WP_Query($args);

            if ($hard_drive_products->have_posts()):
                while ($hard_drive_products->have_posts()):
                    $hard_drive_products->the_post();
                    global $product;
                    ?>

                    <div class="product-card ram-card hover-card hd-item">

                        <!-- Wishlist -->
                        <a href="javascript:void(0)"
                            class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                            data-product-id="<?php echo get_the_ID(); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                                                 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
                                                 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </a>
                        <!-- Image -->
                        <a href="<?php the_permalink(); ?>">
                            <div class="card-image">
                                <?php echo $product->get_image(); ?>
                            </div>
                        </a>

                        <!-- Info -->
                        <div class="card-info">
                            <a href="<?php the_permalink(); ?>">
                                <h3 class="product-title">
                                    <?php the_title(); ?>
                                </h3>
                            </a>

                            <!-- Price -->
                            <p class="price" style="text-decoration: none !important;">
                        
                                <?php if ( $product->is_type('variable') ) : ?>
                                
                                    <?php
                                    $min_price = $product->get_variation_price('min', true);
                                    $max_price = $product->get_variation_price('max', true);
                                    ?>
                                
                                    <span style="color:#ffffff; font-weight:bold;">
                                        ₹<?php echo wc_format_localized_price($min_price); ?>
                                        <?php if($min_price != $max_price): ?>
                                            - ₹<?php echo wc_format_localized_price($max_price); ?>
                                        <?php endif; ?>
                                    </span>
                                
                                <?php else : ?>
                                
                                    <?php if ($product->is_on_sale()) : ?>
                                
                                        <span style="color:#FFD900; text-decoration: line-through; margin-right:8px;">
                                            ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                        </span>
                                
                                        <span style="color:#ffffff; font-weight:bold;">
                                            ₹<?php echo wc_format_localized_price($product->get_sale_price()); ?>
                                        </span>
                                
                                    <?php else : ?>
                                
                                        <span style="color:#ffffff; font-weight:bold;">
                                            ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                        </span>
                                
                                    <?php endif; ?>
                                
                                <?php endif; ?>
                                
                            </p>
                            <!-- Price -->
                            
                            <?php
                                global $product;
                                            
                                if ( $product->is_in_stock() ) {
                                            
                                echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                            
                                } else {
                                            
                                echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                            
                                }
                            ?>
                            
                            <!-- Rating -->
                            <div class="product-rating">
                                <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                            </div>
                        </div>

                        <!-- Add to Cart -->
                        <a href="javascript:void(0)" data-quantity="1" class="ssd-add-to-cart cart-btn ajax-add-to-cart"
                            data-product_id="<?php echo get_the_ID(); ?>" aria-label="Add to cart" rel="nofollow">
                            ADD TO CART
                        </a>
                    </div>

                    <?php
                endwhile;
                wp_reset_postdata();
            endif; ?>

        </div>

        <!-- More Link -->
        <div class="section-footer">
            <?php
            $hd_term = get_term_by('slug', 'hard-drive', 'product_cat');
            if ($hd_term && !is_wp_error($hd_term)):
                $hd_link = get_term_link($hd_term);
                if (!is_wp_error($hd_link)):
                    ?>
                    <a href="<?php echo esc_url($hd_link); ?>" class="more-link special-deal">
                        More products
                    </a>
                    <?php
                endif;
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Latest Gaming Console Section -->
<!--<section class="console-section">-->
<!--    <div class="console-overlay"></div>-->

<!--    <div class="container console-container">-->
<!--        <div class="console-content">-->
<!--            <h2>Latest Gaming<br />Console</h2>-->

<!--            <?php-->
<!--            $gaming_term = get_term_by('slug', 'gaming', 'product_cat');-->

<!--            if ($gaming_term && !is_wp_error($gaming_term)):-->
<!--                $gaming_link = get_term_link($gaming_term);-->

<!--                if (!is_wp_error($gaming_link)):-->
<!--                    ?>-->
<!--                    <a href="<?php echo esc_url($gaming_link); ?>" class="btn-console-shop">-->
<!--                        SHOP NOW-->
<!--                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">-->
<!--                            <line x1="5" y1="12" x2="19" y2="12"></line>-->
<!--                            <polyline points="12 5 19 12 12 19"></polyline>-->
<!--                        </svg>-->
<!--                    </a>-->
<!--                    <?php-->
<!--                endif;-->
<!--            endif;-->
<!--            ?>-->

<!--        </div>-->

<!--        <div class="console-image-wrapper">-->
<!--            <div class="light-ray-container">-->
<!--                <div class="light-ray"></div>-->
<!--            </div>-->
<!--            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/console-controller.png'); ?>"-->
<!--                alt="Gaming Controller" class="console-controller-img" />-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!-- Most Searched Products Section -->
<section class="products-section most-searched-section">
    <div class="container">
        <div class="most-searched-header-container">
            <div class="deco-group">
                <span class="header-red-dot"></span>
                <span class="header-hollow-circle"></span>
            </div>
            <h2>Most Searched Products</h2>
            <div class="deco-group">
                <span class="header-red-dot"></span>
                <span class="header-hollow-circle"></span>
            </div>
        </div>

        <div class="most-searched-grid">

            <?php
            $args = [
                'post_type' => 'product',
                'posts_per_page' => 4,
                'post_status' => 'publish',
            ];

            $query = new WP_Query($args);

            if ($query->have_posts()):
                while ($query->have_posts()):
                    $query->the_post();

                    global $product;
                    $product_id = $product->get_id();
                    ?>

                    <!-- Card -->
                    <div class="ms-card">

                        <div class="ms-card-left">

                            <?php if (!$product->is_in_stock()): ?>
                                <span class="ms-badge sold">SOLD</span>
                                <?php
                            endif; ?>

                            <a href="<?php the_permalink(); ?>">
                                <?php echo $product->get_image('medium'); ?>
                            </a>

                        </div>

                        <div class="ms-card-right">

                            <div class="ms-card-top">

                                <span class="ms-brand">
                                    <?php echo wc_get_product_category_list($product_id); ?>
                                </span>

                                <div class="ms-icons">

                                    <!-- Wishlist -->
                                    <button
                                        class="ms-icon-btn wishlist-btn <?php echo is_product_in_wishlist($product_id) ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr($product_id); ?>">

                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                                             a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
                                             l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>

                                    </button>

                                    <!-- Add to cart -->
                                    <?php echo sprintf(
                                        '<a href="%s"
                                   data-quantity="1"
                                   class="pd-icon-btn ajax_add_to_cart add_to_cart_button"
                                   data-product_id="%d"
                                   rel="nofollow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4h1.5L8 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm.75-3H7.5M11 7H6.312M17 4v6m-3-3h6"/>
                                    </svg>
                                </a>',
                                        esc_url($product->add_to_cart_url()),
                                        esc_attr($product_id)
                                    ); ?>

                                </div>
                            </div>

                            <p class="price">
                                <?php if ($product->is_on_sale()): ?>
                                    ₹<?php echo wc_format_localized_price($product->get_sale_price()); ?>
                                    <span style="color:red;"><del>
                                            ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?></del>
                                    </span>
                                    <?php
                                else: ?>
                                    ₹<?php echo wc_format_localized_price($product->get_regular_price()); ?>
                                    <?php
                                endif; ?>
                            </p>

                            <p class="ms-desc">
                                <a href="<?php the_permalink(); ?>">
                                    <?php echo wp_trim_words(get_the_title(), 8); ?>
                                </a>
                            </p>
                            
                            <?php
                                global $product;
                                            
                                if ( $product->is_in_stock() ) {
                                            
                                echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                            
                                } else {
                                            
                                echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin-bottom:5px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                            
                                }
                            ?>

                        </div>

                    </div>

                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

    </div>
</section>



<!-- Our Top Brands & Promo Section -->
<section class="products-section top-brands-section">
    <div class="container">
        <!-- Header -->
        <div class="top-brands-header">
            <div class="tb-title-decor">
                <span class="tb-dot"></span>
                <span class="tb-circle"></span>
            </div>
            <h2>Our Top Brands</h2>
            <div class="tb-title-decor">
                <span class="tb-circle"></span>
                <span class="tb-dot"></span>
            </div>
        </div>

        <!-- Brands Grid -->
        <!-- Using text/CSS for logos as specific logo assets are not available -->

        <!-- Brands Marquee Wrapper -->
        <div class="brands-marquee-wrapper">
            <div class="brands-marquee-inner">

                <?php
                $brands_query = new WP_Query([
                    'post_type' => 'brand',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ]);

                if ($brands_query->have_posts()):

                    // To make the marquee infinite seamlessly, duplicate the loop of items twice
                    for ($i = 0; $i < 2; $i++) {
                        while ($brands_query->have_posts()):
                            $brands_query->the_post();
                            ?>

                            <div class="brand-item">

                                <?php the_post_thumbnail(
                                    'medium',
                                    [
                                        'class' => 'brand-logo',
                                        'alt' => get_the_title()
                                    ]
                                ); ?>

                            </div>

                            <?php
                        endwhile;
                        // Reset post data for the second loop
                        wp_reset_postdata();
                        // Rewind the posts so the second loop starts from the beginning again
                        $brands_query->rewind_posts();
                    }
                endif;
                ?>

            </div>
        </div>

        <!-- Promo Carousel -->
        <div class="promo-b-carousel-wrapper">
            <button class="promo-arrow prev">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <div class="promo-b-grid">

                <?php

                // Get random product category
                $terms = get_terms([
                    'taxonomy' => 'product_cat',
                    'hide_empty' => true,
                ]);

                if (!empty($terms) && !is_wp_error($terms)):

                    $random_cat = $terms[array_rand($terms)];

                    // Get 3 products from that category
                    $args = [
                        'post_type' => 'product',
                        'posts_per_page' => 3,
                        'tax_query' => [
                            [
                                'taxonomy' => 'product_cat',
                                'field' => 'term_id',
                                'terms' => $random_cat->term_id,
                            ]
                        ]
                    ];

                    $loop = new WP_Query($args);

                    if ($loop->have_posts()):
                        while ($loop->have_posts()):
                            $loop->the_post();

                            global $product;
                            ?>

                            <div class="promo-b-card">

                                <div class="promo-b-content">

                                    <h3>
                                        <?php echo wp_trim_words(get_the_title(), 5, '<br>'); ?>
                                    </h3>
                                    <?php
                                        global $product;
                                                    
                                        if ( $product->is_in_stock() ) {
                                                    
                                        echo '<p class="product-stock in-stock" style="color:#22b965;font-size:13px;margin:5px 0px"><i class="fa-solid fa-check"></i> In Stock</p>';
                                                    
                                        } else {
                                                    
                                        echo '<p class="product-stock out-stock" style="color:#f74949;font-size:13px;margin:5px 0px"><i class="fa-solid fa-xmark"></i> Out of Stock</p>';
                                                    
                                        }
                                    ?>
                                    <a href="<?php the_permalink(); ?>" class="promo-shop-link">
                                        SHOP NOW <span class="arrow">&gt;</span>
                                    </a>

                                </div>

                                <div class="promo-b-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php echo $product->get_image('medium'); ?>
                                    </a>
                                </div>

                            </div>

                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                endif;
                ?>

            </div>


            <button class="promo-arrow next">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <!-- Footer More Link -->
        <div class="section-footer">
            <a href="<?php echo home_url(); ?>/shop/" class="more-text special-deal">More products</a>
        </div>
    </div>
</section>

<!--Service Features Section -->
<section class="customer-reviews-section"
    style="background-color: #0d0d0d; background-image: url('https://www.transparenttextures.com/patterns/stardust.png'); padding: 60px 0; color: #fff; font-family: 'Poppins', sans-serif; position: relative; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2;">
        <!-- Top Features Row -->
        <div class="cr-features-row"
            style="display: flex; justify-content: space-between; align-items: stretch; margin-bottom: 60px; padding: 0 20px; text-align: left; flex-wrap: wrap;">

            <!-- Feature 1 -->
            <div class="cr-feature"
                style="flex: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 200px; padding: 15px;">
                <div class="cr-icon" style="color: #ff3e3e;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <div class="cr-text">
                    <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600; color: #fff;">Safe Delivery</h4>
                    <p style="margin: 0; font-size: 12px; color: #aaa; line-height: 1.4;">All our products are safely
                        packed and insured.</p>
                </div>
            </div>

            <div class="cr-divider" style="width: 1px; background-color: #333; margin: 15px 0;"></div>

            <!-- Feature 2 -->
            <div class="cr-feature"
                style="flex: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 200px; padding: 15px;">
                <div class="cr-icon" style="color: #ff3e3e;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v8"></path>
                        <path d="M10 10h4"></path>
                        <path d="M10 14h4"></path>
                    </svg>
                </div>
                <div class="cr-text">
                    <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600; color: #fff;">Best Price</h4>
                    <p style="margin: 0; font-size: 12px; color: #aaa; line-height: 1.4;">Get the best prices, value and
                        deals on products.</p>
                </div>
            </div>

            <div class="cr-divider" style="width: 1px; background-color: #333; margin: 15px 0;"></div>

            <!-- Feature 3 -->
            <div class="cr-feature"
                style="flex: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 200px; padding: 15px;">
                <div class="cr-icon" style="color: #ff3e3e;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                </div>
                <div class="cr-text">
                    <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600; color: #fff;">100% Genuine</h4>
                    <p style="margin: 0; font-size: 12px; color: #aaa; line-height: 1.4;">Shop with full assurance. All
                        our products are genuine.</p>
                </div>
            </div>

            <div class="cr-divider" style="width: 1px; background-color: #333; margin: 15px 0;"></div>

            <!-- Feature 4 -->
            <div class="cr-feature"
                style="flex: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 200px; padding: 15px;">
                <div class="cr-icon" style="color: #ff3e3e;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1v-4h3v2z"></path>
                        <path d="M3 19a2 2 0 0 0 2 2h1v-4H3v2z"></path>
                    </svg>
                </div>
                <div class="cr-text">
                    <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600; color: #fff;">Tech Support</h4>
                    <p style="margin: 0; font-size: 12px; color: #aaa; line-height: 1.4;">Stuck anywhere? All our
                        customers get tech support.</p>
                </div>
            </div>
        </div>

        <!-- Customer Reviews Section Title -->
        <div class="cr-header" style="text-align: center; margin-bottom: 40px;">
            <h2 style="font-size: 28px; font-weight: 700; margin: 0; color: #fff;">
                <!--<span style="color: #ff3e3e;">CUSTOMER</span>-->TESTIMONIALS</h2>
            <div class="cr-header-line"
                style="width: 80px; height: 3px; background-color: #ff3e3e; margin: 15px auto 0; border-radius: 2px;">
            </div>
        </div>

        <!-- Reviews Carousel Grid -->
        <!-- Reviews Carousel Grid -->
        <div class="cr-carousel-container"
            style="position: relative; overflow-x: auto; padding-bottom: 20px; scrollbar-width: none;">

            <div class="cr-reviews-grid"
                style="display: flex; gap: 20px; width: max-content; padding: 10px 20px; margin: 0 auto; justify-content: flex-start;">

                <?php

                $args = array(
                    'post_type' => 'customer_reviews',
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                );

                $query = new WP_Query($args);

                if ($query->have_posts()):

                    while ($query->have_posts()):
                        $query->the_post();

                        $name = get_the_title(); // Customer Name
                        $rating = get_post_meta(get_the_ID(), 'rating', true);
                        $message = get_post_meta(get_the_ID(), 'review_message', true);

                        ?>

                        <!-- Card -->
                        <div class="cr-review-card"
                            style="background: #fff; padding: 25px; border-radius: 12px; width: 320px; display: flex; flex-direction: column; justify-content: space-between; min-height: 200px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">

                            <p class="cr-review-text"
                                style="font-size: 16px; line-height: 1.4; margin-bottom: 20px; color: #4B4B4B;">

                                <?php echo esc_html($message); ?>

                            </p>

                            <div>

                                <!-- Rating -->
                                <div class="cr-review-rating" style="color: #ECC02E; font-size: 16px; margin-bottom: 5px;">

                                    <?php

                                    for ($i = 1; $i <= 5; $i++) {

                                        echo ($i <= $rating) ? '★' : '☆';

                                    }

                                    ?>

                                </div>

                                <!-- Customer Name -->
                                <p class="cr-reviewer" style="font-size: 14px; font-weight: 700; margin: 0; color: #1E1E1E;">

                                    <?php echo esc_html($name); ?>

                                </p>

                            </div>

                        </div>

                        <?php

                    endwhile;
                    wp_reset_postdata();

                endif;

                ?>

            </div>

        </div>



        <!-- Pagination dots -->
        <div class="cr-pagination" style="display: flex; justify-content: center; gap: 8px; margin-top: 20px;">

            <?php

            $total_posts = $query->post_count;

            for ($i = 0; $i < $total_posts; $i++) {
                $active = ($i == 0) ? 'background-color:#ff3e3e; opacity:1;' : '';
                echo '<span class="cr-dot" style="width: 8px; height: 8px; background-color: #555; border-radius: 50%; opacity: 0.5; ' . $active . '"></span>';

            }

            ?>

        </div>
    </div>

    <style>
        @media(max-width: 768px) {
            .cr-features-row {
                flex-direction: column;
                align-items: center !important;
                text-align: center !important;
            }

            .cr-feature {
                align-items: center !important;
            }

            .cr-divider {
                width: 100% !important;
                height: 1px !important;
                margin: 20px 0 !important;
            }
        }

        .cr-carousel-container::-webkit-scrollbar {
            display: none;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.querySelector('.cr-carousel-container');
            const grid = document.querySelector('.cr-reviews-grid');
            if (!container || !grid) return;

            let isDown = false;
            let startX;
            let scrollLeft;
            let autoScrollInterval;

            const dots = document.querySelectorAll('.cr-pagination .cr-dot');
            const cards = document.querySelectorAll('.cr-review-card');

            function updateActiveDot() {
                if (!dots.length || !cards.length) return;
                const scrollPos = container.scrollLeft;
                const containerCenter = container.clientWidth / 2;

                let minDiff = Infinity;
                let activeIndex = 0;

                // Find card closest to viewport center
                cards.forEach((card, index) => {
                    const cardCenter = card.offsetLeft + (card.offsetWidth / 2) - scrollPos;
                    const diff = Math.abs(cardCenter - containerCenter);
                    if (diff < minDiff) {
                        minDiff = diff;
                        activeIndex = index;
                    }
                });

                // Update dots
                dots.forEach((dot, index) => {
                    if (index === activeIndex) {
                        dot.style.backgroundColor = '#ff3e3e';
                        dot.style.opacity = '1';
                    } else {
                        dot.style.backgroundColor = '#555';
                        dot.style.opacity = '0.5';
                    }
                });
            }

            // Listen to scroll to update dots
            container.addEventListener('scroll', updateActiveDot);

            // Auto Scroll Function
            function startAutoScroll() {
                autoScrollInterval = setInterval(() => {
                    container.scrollLeft += 1;
                    if (container.scrollLeft >= (grid.scrollWidth - container.clientWidth)) {
                        container.scrollLeft = 0; // Loop back
                    }
                }, 30);
            }

            function stopAutoScroll() {
                clearInterval(autoScrollInterval);
            }

            // Mouse Events for Dragging
            container.addEventListener('mousedown', (e) => {
                isDown = true;
                container.classList.add('active');
                startX = e.pageX - container.offsetLeft;
                scrollLeft = container.scrollLeft;
                stopAutoScroll();
            });

            container.addEventListener('mouseleave', () => {
                if (!isDown) return;
                isDown = false;
                container.classList.remove('active');
                startAutoScroll();
            });

            container.addEventListener('mouseup', () => {
                isDown = false;
                container.classList.remove('active');
                startAutoScroll();
            });

            container.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const walk = (x - startX) * 2; // Scroll-fast
                container.scrollLeft = scrollLeft - walk;
            });

            // Start animation and calc initial dot
            startAutoScroll();
            setTimeout(updateActiveDot, 100);
        });
    </script>
</section>

<!-- FAQs Section -->
<section class="faqs-section"
    style="background: #000000; padding: 60px 0; color: #fff; font-family: 'Lato', sans-serif;">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
        <h2
            style="font-weight: 700; font-size: 36px; line-height: 43px; text-align: center; text-transform: uppercase; margin-bottom: 40px; color: #FFFFFF;">
            FAQs
        </h2>

        <div class="faq-list" style="display: flex; flex-direction: column; gap: 16px;">

            <?php

            $args = array(
                'post_type' => 'faq',
                'posts_per_page' => -1,
                'post_status' => 'publish'
            );

            $query = new WP_Query($args);

            while ($query->have_posts()):
                $query->the_post();
                $question = get_the_title();
                $answer = get_post_meta(get_the_ID(), 'faq_answer', true);

                ?>

                <div class="faq-item"
                    style="border: 1px solid #E0E0E0; border-radius: 4px; padding: 17px; display: flex; flex-direction: column; cursor: pointer; overflow: hidden;">

                    <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center;">

                        <h6 style="margin: 0; font-weight: 700; font-size: 20px; line-height: 24px; color: #FFFFFF;">

                            <?php echo esc_html($question); ?>

                        </h6>

                        <div class="faq-icon"
                            style="min-width: 14px; height: 14px; display: flex; align-items: center; justify-content: center; position: relative; transition: transform 0.3s ease;">

                            <div style="position: absolute; width: 14px; height: 1.5px; background-color: #F74545;"></div>

                            <div class="vertical-line"
                                style="position: absolute; width: 1.5px; height: 14px; background-color: #F74545; transition: transform 0.3s ease;">
                            </div>

                        </div>

                    </div>


                    <div class="faq-answer"
                        style="opacity: 1; transition: max-height 0.3s ease, opacity 0.3s ease, margin-top 0.3s ease;">

                        <p style="margin: 0; color: #ccc; font-size: 16px; line-height: 1.5;">

                            <?php echo esc_html($answer); ?>

                        </p>

                    </div>

                </div>

                <?php
            endwhile;
            wp_reset_postdata(); ?>

        </div>
    </div>

    <style>
        .faq-item {
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            background-color: #111;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height 0.4s ease, opacity 0.4s ease, margin-top 0.4s ease;
        }

        /* Active state styles */
        .faq-item.active .faq-answer {
            max-height: 500px;
            opacity: 1;
            margin-top: 15px;
        }

        .faq-item.active .faq-icon {
            transform: rotate(90deg);
        }

        .faq-item.active .faq-icon .vertical-line {
            transform: rotate(90deg);
            opacity: 0;
        }

        @media(max-width: 768px) {
            .faq-question h6 {
                font-size: 16px !important;
                line-height: 20px !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                item.addEventListener('click', () => {
                    // Toggle active class
                    item.classList.toggle('active');
                });
            });
        });
    </script>
</section>

<!-- Why Storage Hub Section -->
<section class="why-storage-hub-section"
    style="background: #1C1C1C; padding: 60px 0; color: #fff; font-family: 'Lato', sans-serif;">
    <div class="container" style="max-width: 1760px; margin: 0 auto; padding: 0 40px;">
        <div class="wsh-container"
            style="background: #333333; border-radius: 10px; padding: 40px 80px; min-height: 554px; display: flex; flex-wrap: wrap; gap: 40px; align-items: stretch;">

            <!-- Left Content -->
            <div class="wsh-content"
                style="flex: 1; min-width: 320px; display: flex; flex-direction: column; justify-content: center;">
                <h2
                    style="font-weight: 700; font-size: 34px; line-height: 1.2; text-transform: uppercase; margin-bottom: 40px; color: #FCFCFC;">
                    <span style="color: #E60000;">Why</span> Storage Hub ?
                </h2>

                <div class="wsh-features-list" style="display: flex; flex-direction: column; gap: 30px;">
                    <!-- Feature 1 -->
                    <div class="wsh-feature" style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="wsh-icon"
                            style="flex-shrink: 0; width: 40px; height: 40px; color: #E60000; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; font-size: 20px; color: #FCFCFC;">Genuine &
                                Branded Products</h6>
                            <p style="margin: 0; font-weight: 400; font-size: 14px; color: #FCFCFC; line-height: 1.4;">
                                We provide 100% original RAM, SSD, Hard Drives, and Pen Drives from trusted global
                                brands, ensuring reliability, performance, and long-lasting usage.</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="wsh-feature" style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="wsh-icon"
                            style="flex-shrink: 0; width: 40px; height: 40px; color: #E60000; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; font-size: 20px; color: #FCFCFC;">Fast &
                                Secure Delivery</h6>
                            <p style="margin: 0; font-weight: 400; font-size: 14px; color: #FCFCFC; line-height: 1.4;">
                                We ensure quick order processing and safe packaging so your products reach you on time
                                and in perfect condition.</p>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="wsh-feature" style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="wsh-icon"
                            style="flex-shrink: 0; width: 40px; height: 40px; color: #E60000; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg>
                        </div>
                        <div>
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; font-size: 20px; color: #FCFCFC;">Dedicated
                                Customer Support</h6>
                            <p style="margin: 0; font-weight: 400; font-size: 14px; color: #FCFCFC; line-height: 1.4;">
                                Our support team is always ready to assist you with product selection, order queries,
                                and after-sales service.</p>
                        </div>
                    </div>

                    <!-- Feature 4 -->
                    <div class="wsh-feature" style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="wsh-icon"
                            style="flex-shrink: 0; width: 40px; height: 40px; color: #E60000; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <div>
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; font-size: 20px; color: #FCFCFC;">Easy &
                                Secure Online Shopping</h6>
                            <p style="margin: 0; font-weight: 400; font-size: 14px; color: #FCFCFC; line-height: 1.4;">
                                Reliable service, best prices</p>
                        </div>
                    </div>

                    <!-- Feature 5 -->
                    <div class="wsh-feature" style="display: flex; gap: 20px; align-items: flex-start;">
                        <div class="wsh-icon"
                            style="flex-shrink: 0; width: 40px; height: 40px; color: #E60000; display: flex; align-items: center; justify-content: center;">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </div>
                        <div>
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; font-size: 20px; color: #FCFCFC;">One-Stop
                                IT Hardware Store</h6>
                            <p style="margin: 0; font-weight: 400; font-size: 14px; color: #FCFCFC; line-height: 1.4;">
                                Your single destination to buy RAM, SSD, Hard Drives, and Pen Drives online at the best
                                price with trusted service.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Video Placeholder -->
            <div class="wsh-video" style="flex: 1; min-width: 320px; display: flex; align-items: stretch;">
                <iframe src="https://www.youtube.com/embed/DN62xmsVCMc?si=X0tNM2kTMJtXWbCo" title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                    style="width: 100%; height: 100%; min-height: 474px; background-color: #000; border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.5);"></iframe>
            </div>

        </div>
    </div>
</section>

<!-- Value Props Footer Banner -->
<section class="value-props-banner"
    style="background: #000000; border-top: 1px solid #222222; border-bottom: 1px solid #222222; padding: 40px 0; overflow: hidden; position: relative;">
    <!-- Left Horizontal Divider -->
    <div
        style="position: absolute; height: 1px; left: 20px; right: calc(50% + 250px); top: 50%; transform: translateY(-50%); opacity: 0.5; border-top: 1px dashed #333333; z-index: 1;">
    </div>

    <!-- Right Horizontal Divider -->
    <div
        style="position: absolute; height: 1px; left: calc(50% + 250px); right: 20px; top: 50%; transform: translateY(-50%); opacity: 0.5; border-top: 1px dashed #333333; z-index: 1;">
    </div>

    <div class="container" style="max-width: 1200px; margin: 0 auto; position: relative; z-index: 2;">
        <div style="display: flex; justify-content: center; align-items: center; gap: 80px; flex-wrap: wrap;">

            <!-- Prop 1: Fastest Doorstep Delivery -->
            <div style="display: flex; align-items: center; gap: 15px; background: #000; padding: 0 20px;">
                <div
                    style="width: 32px; height: 32px; color: #3B82F6; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <span
                    style="font-family: 'Poppins', sans-serif; font-weight: 500; font-size: 14px; line-height: 22px; letter-spacing: 0.5px; color: #FFFFFF; white-space: nowrap;">
                    Fastest Doorstep Delivery
                </span>
            </div>

            <!-- Prop 2: 100% Authentic Products -->
            <div style="display: flex; align-items: center; gap: 15px; background: #000; padding: 0 20px;">
                <div
                    style="width: 32px; height: 32px; color: #EF4444; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <polyline points="9 12 11 14 15 10"></polyline>
                    </svg>
                </div>
                <span
                    style="font-family: 'Poppins', sans-serif; font-weight: 500; font-size: 14px; line-height: 22px; letter-spacing: 0.5px; color: #FFFFFF; white-space: nowrap;">
                    100% Authentic Products
                </span>
            </div>

        </div>
    </div>
</section>

<!-- Promo Grid Section -->

<!-- Global Hover Elements -->
<div id="global-hover-overlay"></div>
<div id="global-hover-popup">
    <img src="" alt="Product Preview" id="global-popup-img">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Select both white cards (SSD) and RAM cards
        const cards = document.querySelectorAll('.product-card-white, .ram-card');
        const globalOverlay = document.getElementById('global-hover-overlay');
        const globalPopup = document.getElementById('global-hover-popup');
        const globalImg = document.getElementById('global-popup-img');
        let hoverTimeout;

        cards.forEach(card => {
            card.addEventListener('mouseenter', function () {
                // Find image source from the hidden local popup
                const localImg = this.querySelector('.hover-image-popup img');
                if (localImg && localImg.src) {
                    globalImg.src = localImg.src;

                    // Add active class after delay (matching CSS transition delay)
                    // Actually CSS handles the delay if we just add the class immediately?
                    // The CSS says: transition: opacity 0.4s ease 0.5s
                    // So adding the class immediately starts the 0.5s delay.
                    globalOverlay.classList.add('active');
                    globalPopup.classList.add('active');
                }
            });

            card.addEventListener('mouseleave', function () {
                globalOverlay.classList.remove('active');
                globalPopup.classList.remove('active');
            });
        });

        // New Model Toggle Logic
        // dot slide starting
        const nmSlides = document.querySelectorAll('.new-model-slide');
        const nmPrevBtn = document.querySelector('.nm-nav-arrow.nm-prev');
        const nmNextBtn = document.querySelector('.nm-nav-arrow.nm-next');
        let currentModelIndex = 0;

        function showModelSlide(index) {
            // Toggle active class on slides
            nmSlides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.add('active-slide');
                } else {
                    slide.classList.remove('active-slide');
                }
            });
        }

        if (nmPrevBtn && nmNextBtn) {
            nmPrevBtn.addEventListener('click', () => {
                currentModelIndex = (currentModelIndex - 1 + nmSlides.length) % nmSlides.length;
                showModelSlide(currentModelIndex);
            });

            nmNextBtn.addEventListener('click', () => {
                currentModelIndex = (currentModelIndex + 1) % nmSlides.length;
                showModelSlide(currentModelIndex);
            });
        }

        // All Segments Carousel Logic
        const segmentScroll = document.querySelector('.segments-scroll');
        const prevSegmentBtn = document.querySelector('.prev-segment');
        const nextSegmentBtn = document.querySelector('.next-segment');

        if (segmentScroll && prevSegmentBtn && nextSegmentBtn) {
            prevSegmentBtn.addEventListener('click', () => {
                segmentScroll.scrollBy({ left: -320, behavior: 'smooth' }); // Scroll by card width + gap
            });

            nextSegmentBtn.addEventListener('click', () => {
                segmentScroll.scrollBy({ left: 320, behavior: 'smooth' });
            });
        }

        // Automatic Slideshow for New Model Section
        let autoSlideInterval = setInterval(() => {
            if (nmNextBtn) nmNextBtn.click();
        }, 3000); // 3 seconds interval

        // Reset timer on manual interaction
        if (nmPrevBtn && nmNextBtn) {
            [nmPrevBtn, nmNextBtn].forEach(btn => {
                btn.addEventListener('click', () => {
                    clearInterval(autoSlideInterval);
                    autoSlideInterval = setInterval(() => {
                        if (nmNextBtn) nmNextBtn.click();
                    }, 3000);
                });
            });
        }

        // Trending SSD Carousel Logic
        const ssdGrid = document.querySelector('.trending-ssd .ram-grid');
        const headerPrev = document.querySelector('.trending-ssd .nav-prev');
        const headerNext = document.querySelector('.trending-ssd .nav-next');
        const sidePrev = document.querySelector('.trending-ssd .carousel-prev');
        const sideNext = document.querySelector('.trending-ssd .carousel-next');

        // Scroll amount = roughly one card width + gap (approx 300px)
        // Or dynamic check:
        const getScrollAmount = () => {
            const card = ssdGrid.querySelector('.ram-card');
            return card ? card.offsetWidth + 20 : 300;
        };

        const scrollSSD = (direction) => {
            if (ssdGrid) {
                const amount = getScrollAmount();
                ssdGrid.scrollBy({ left: direction * amount, behavior: 'smooth' });
            }
        };

        if (headerPrev) headerPrev.addEventListener('click', () => scrollSSD(-1));
        if (headerNext) headerNext.addEventListener('click', () => scrollSSD(1));
        if (sidePrev) sidePrev.addEventListener('click', () => scrollSSD(-1));
        if (sideNext) sideNext.addEventListener('click', () => scrollSSD(1));

        // Pagination Logic for Sections
        function setupPagination(gridSelector, itemSelector, prevBtnSelector, nextBtnSelector) {
            const grid = document.querySelector(gridSelector);
            if (!grid) return;
            const items = grid.querySelectorAll(itemSelector);
            const prevBtn = document.querySelector(prevBtnSelector);
            const nextBtn = document.querySelector(nextBtnSelector);

            let currentPage = 1;
            const itemsPerPage = 10;
            const totalPages = Math.ceil(items.length / itemsPerPage);

            function showPage(page) {
                items.forEach((item, index) => {
                    if (index >= (page - 1) * itemsPerPage && index < page * itemsPerPage) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
                currentPage = page;
                if (prevBtn) prevBtn.style.opacity = currentPage === 1 ? '0.5' : '1';
                if (nextBtn) nextBtn.style.opacity = currentPage === totalPages ? '0.5' : '1';
            }

            if (prevBtn) prevBtn.addEventListener('click', () => {
                if (currentPage > 1) showPage(currentPage - 1);
            });
            if (nextBtn) nextBtn.addEventListener('click', () => {
                if (currentPage < totalPages) showPage(currentPage + 1);
            });

            showPage(1); // Initialize
        }

        setupPagination('.ssd-paginated-grid', '.ssd-item', '.ssd-prev-btn', '.ssd-next-btn');
        setupPagination('.ram-paginated-grid', '.ram-item', '.ram-prev-btn', '.ram-next-btn');
        setupPagination('.pd-paginated-grid', '.pd-item', '.pd-prev-btn', '.pd-next-btn');
    });
</script>

<style>
    /* =========================================
   Trending Pendrive Section (New Design for Reference Image)
   ========================================= */

    /* Card Container */
    .pendrive-new-card {
        background-color: #1A1A1A;
        border: 1px solid #e60000;
        /* Matching the RAM/SSD red border */
        border-radius: 12px;
        padding: 15px;
        position: relative;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        /* Changed from space-between */
        align-items: center;
        height: 100%;
        min-height: 380px;
        margin: 0 auto;
        width: 100%;
    }

    .pendrive-new-card:hover {
        border-color: #ff3e3e;
        background-color: #000000;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    /* Image Wrapper */
    .pd-img-wrap {
        width: 100%;
        flex: 1;
        /* Expand to fill available space */
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
        position: relative;
        overflow: hidden;
    }

    .pd-img-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }


    .pd-details {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        /* Align icons with the price at the bottom */
        width: 100%;
        margin-top: auto;
        /* Push to bottom */
        padding: 0 5px;
    }

    /* Left Side Info */
    .pd-info-left {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
    }



    /* Specific Icon Tweaks */
    .icon-btn-new svg {
        stroke-width: 2.5px;
    }

    /* ==========================================================================
   FINAL OVERRIDE FOR CARDS (SSD, ACCESSORIES, HARD DRIVE)
   ========================================================================== */
    html body .ex-ssd-card,
    html body .external-ssd-card,
    html body .ram-card {
        border: 2px solid #FF5722 !important;
        background-color: #000 !important;
        transition: all 0.3s ease !important;
    }

    html body .ex-ssd-card:hover,
    html body .external-ssd-card:hover,
    html body .ram-card:hover {
        border: 2px solid #E63946 !important;
        background-color: #0A0A0A !important;
        box-shadow: none !important;
        z-index: 999 !important;
    }

    /* Dot Blinking Animation */
    @keyframes dot-blink {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }

        100% {
            opacity: 1;
        }
    }

    /* Apply animation on title/header hover */
    .section-header:hover .title-dot,
    .most-searched-header-container:hover .header-red-dot,
    .top-brands-header:hover .tb-dot {
        animation: dot-blink 0.8s infinite ease-in-out;
    }

    /* Ensure the dot color is E50914 where applicable */
    .title-dot,
    .header-red-dot,
    .red-dot {
        background-color: #E50914 !important;
    }


    /* Background Overlay Section (Trending SSD, External SSD, Hard Drive) */

    /* Hide Top Bar on Mobile */
    @media (max-width: 768px) {
        .top-bar {
            display: none !important;
        }


    }

    /* Pagination class to overcome !important flex issues */
    .pagination-item-hidden {
        display: none !important;
    }
</style>

<!-- Offer Popup Modal -->
<div id="offer-modal-overlay" class="offer-modal-overlay">
    <div class="offer-modal-content">
        <button id="offer-modal-close" class="offer-modal-close">&times;</button>
        <div class="offer-modal-inner">
            <h2 class="offer-modal-title">Offer Update!</h2>
            <p class="offer-modal-text">
                Unlock Exclusive Savings! Get <span class="offer-price">₹100 Off</span> On Your First Order And
                <br><span class="offer-price" style="display:inline-block; margin-top:8px;">₹50 Off</span> On Your
                Second—Automatically Applied At Checkout.
            </p>
            <a href="<?php echo home_url('/shop/'); ?>" class="offer-modal-btn">View All Offers</a>
        </div>
    </div>
</div>

<style>
    /* Offer Popup Modal Styles */
    .offer-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.85);
        /* Darker backdrop to match screenshot */
        z-index: 999999;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.4s ease, visibility 0.4s ease;
        backdrop-filter: blur(5px);
    }

    .offer-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .offer-modal-content {
        background: #000;
        border: 3px solid #fff;
        border-radius: 4px;
        /* Sharp aesthetic */
        width: 90%;
        max-width: 600px;
        padding: 12px;
        /* White border offset effect */
        position: relative;
        transform: scale(0.9);
        transition: transform 0.4s cubic-bezier(0.18, 0.89, 0.32, 1.28);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
    }

    .offer-modal-overlay.active .offer-modal-content {
        transform: scale(1);
    }

    .offer-modal-close {
        position: absolute;
        top: -15px;
        right: -15px;
        background: #fff;
        color: #e60000;
        border: 2px solid #fff;
        border-radius: 50%;
        width: 34px;
        height: 34px;
        font-size: 22px;
        line-height: 1;
        font-weight: bold;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        z-index: 10;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .offer-modal-close:hover {
        transform: scale(1.1);
    }

    .offer-modal-inner {
        border: 1px dotted #333;
        /* Inner border to match the dotted dark aesthetic */
        padding: 50px 40px;
        text-align: center;
        background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
        background-image: radial-gradient(#222 1px, transparent 1px);
        background-size: 20px 20px;
    }

    .offer-modal-title {
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 25px;
        letter-spacing: 0.5px;
    }

    .offer-modal-text {
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 40px;
        font-weight: 400;
    }

    .offer-price {
        color: #e60000;
        font-weight: 700;
        font-size: 20px;
    }

    .offer-modal-btn {
        display: inline-block;
        background: #e60000;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: capitalize;
        text-decoration: none;
        padding: 14px 50px;
        border-radius: 3px;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .offer-modal-btn:hover {
        background: #cc0000;
        color: #fff;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .offer-modal-inner {
            padding: 40px 20px;
        }

        .offer-modal-title {
            font-size: 24px;
        }

        .offer-modal-text {
            font-size: 14px;
        }

        .offer-price {
            font-size: 18px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Show modal after 1.5 seconds if it hasn't been closed in this session
        const modal = document.getElementById('offer-modal-overlay');
        const closeBtn = document.getElementById('offer-modal-close');

        if (modal && !sessionStorage.getItem('offerModalClosed')) {
            setTimeout(() => {
                modal.classList.add('active');
            }, 1500);
        }

        // Close modal function
        const closeModal = () => {
            if (modal) {
                modal.classList.remove('active');
                sessionStorage.setItem('offerModalClosed', 'true');
            }
        };

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        // Close on outside click
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }
        // Pagination for Trenind SSD, RAM, Pendrive
        function setupPagination(gridSelector, prevBtnSelector, nextBtnSelector, itemSelector) {
            let currentPage = 1;
            const items = document.querySelectorAll(itemSelector);
            if (items.length === 0) return;
            const itemsPerPage = 10;
            const totalPages = Math.ceil(items.length / itemsPerPage);

            function updateView() {
                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                items.forEach((item, index) => {
                    if (index >= start && index < end) {
                        item.classList.remove('pagination-item-hidden');
                    } else {
                        item.classList.add('pagination-item-hidden');
                    }
                });
            }

            const prevBtn = document.querySelector(prevBtnSelector);
            const nextBtn = document.querySelector(nextBtnSelector);

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (currentPage > 1) {
                        currentPage--;
                        updateView();
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        currentPage++;
                        updateView();
                    }
                });
            }
            updateView();
        }

        setupPagination('.ssd-paginated-grid', '.ssd-prev-btn', '.ssd-next-btn', '.ssd-item');
        setupPagination('.ram-paginated-grid', '.ram-prev-btn', '.ram-next-btn', '.ram-item');
        setupPagination('.pd-paginated-grid', '.pd-prev-btn', '.pd-next-btn', '.pd-item');
        setupPagination('.ex-ssd-paginated-grid', '.ex-ssd-prev-btn', '.ex-ssd-next-btn', '.ex-ssd-item');
        setupPagination('.acc-paginated-grid', '.acc-prev-btn', '.acc-next-btn', '.acc-item');
        setupPagination('.hd-paginated-grid', '.hd-prev-btn', '.hd-next-btn', '.hd-item');
    });
</script>

<?php get_footer(); ?>