<template>
    <footer class="py-3" style="background-color: #ffe066">
        <div class="container">
            <!-- Top Section-->
            <div class="row text-center text-md-start mb-3">
                <!-- Contact Info-->
                <div class="col-md-6 mb-2 mb-md-0">
                    <h6 class="fw-bold">Contact Us</h6>
                    <p class="mb-1">
                        Email:
                        <a
                            href="mailto:info@parentingtips.com"
                            class="text-dark"
                        >
                            info@parentingtips.com
                        </a>
                    </p>
                    <p class="mb-0">
                        Phone:
                        <a href="tel:+1234567890" class="text-dark">
                            +1 234 567 890
                        </a>
                    </p>
                </div>

                <!-- Social Media Links-->
                <div class="col-md-6">
                    <div class="p-3 rounded">
                        <h5 class="fw-bold mb-5 text-decoration-underline">
                            Follow Us
                        </h5>

                        <a
                            href="https://www.facebook.com/"
                            target="_blank"
                            class="text-dark bg-blue-500 rounded-md p-1 d-block d-md-inline me-md-3 mb-2 mr-2"
                        >
                            Facebook
                        </a>

                        <a
                            href="https://www.twitter.com/"
                            target="_blank"
                            class="text-dark bg-blue-300 rounded-md p-1 d-block d-md-inline me-md-3 mb-2 mr-2"
                        >
                            Twitter
                        </a>

                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            class="text-dark bg-pink-300 rounded-md p-1 d-block d-md-inline"
                        >
                            Instagram
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-dark" />

            <!-- Copyright-->
            <div class="text-center">
                <small class="text-dark">
                    &copy; {{ new Date().getFullYear() }} Parenting Tips Blog.
                    All rights reserved.
                </small>
            </div>
        </div>
    </footer>
</template>
