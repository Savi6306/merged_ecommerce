<footer class="footer-teal pt-5 pb-3 mt-5">
    <div class="container text-white">

        <div class="row">


        <hr class="footer-line">

        <div class="text-center small opacity-75">
            © {{ date('Y') }} PGMS — All Rights Reserved.
        </div>

    </div>
</footer>

<style>
    /* Main footer background using your logo color */
    .footer-teal {
        background: #009688; /* Teal Green */
        color: white !important;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        display: block;
        margin-bottom: 6px;
        transition: 0.3s ease;
    }

    .footer-link:hover {
        color: #ffffff;
        padding-left: 5px;
    }

    .social-icon {
        color: white;
        font-size: 1.5rem;
        transition: 0.3s ease;
    }

    .social-icon:hover {
        color: #c8f7f4; /* Lighter teal glow */
        transform: scale(1.15);
    }

    .footer-line {
        border-color: rgba(255, 255, 255, 0.3);
    }
</style>
