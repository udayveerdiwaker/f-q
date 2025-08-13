<!-- <?php include 'header.php'; ?> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Section</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</head>

<body>
    <section class="faq-section py-3 bg_section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-12 ">

                    <p class="fw-bold text-center">
                        Frequently asked questions
                    </p>

                    <div class="mb-4">
                        <div class="row justify-content-center">
                            <div class="  search-wrapper" id="search-wrapper">
                                <label for="search" class="searchicon fas fa-search"></label>

                                <input type="text" id="search" class="form-control search" placeholder="Search for a questions" onkeyup="searchFAQ()">
                            </div>
                        </div>
                    </div>
                    <div class="accordion accordion-flush mt-2" id="accordionExample">
                        <!-- 2: coll2 -->
                        <div class="accordion-item m-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#coll2" aria-expanded="false" aria-controls="coll2">
                                    <h5>Lorem ipsum dolor sit amet consectetur adipisicing elit.</h5>
                                </button>
                            </h2>
                            <div id="coll2" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quo natus provident ducimus dolor consectetur fugiat reiciendis aliquid, ipsam numquam architecto laborum.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item m-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#coll3" aria-expanded="false" aria-controls="coll3">
                                    <h5>Lorem ipsum dolor sit amet consectetur adipisicing elit.</h5>
                                </button>
                            </h2>
                            <div id="coll3" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quo natus provident ducimus dolor consectetur fugiat reiciendis aliquid, ipsam numquam architecto laborum.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item m-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#coll4" aria-expanded="false" aria-controls="coll4">
                                    <h5>Lorem ipsum dolor sit amet consectetur adipisicing elit.</h5>
                                </button>
                            </h2>
                            <div id="coll4" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quo natus provident ducimus dolor consectetur fugiat reiciendis aliquid, ipsam numquam architecto laborum.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item m-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#coll5" aria-expanded="false" aria-controls="coll5">
                                    <h5>Lorem ipsum dolor sit amet consectetur adipisicing elit.</h5>
                                </button>
                            </h2>
                            <div id="coll5" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quo natus provident ducimus dolor consectetur fugiat reiciendis aliquid, ipsam numquam architecto laborum.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>