<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusFind - Found Items</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/found-items.css" rel="stylesheet">
</head>
<body>
<?php $cf_base = '../'; include __DIR__ . '/../shared-sidebar.php'; ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-xl">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 2 21 6v5c0 5.1-3.8 9.8-9 11-5.2-1.2-9-5.9-9-11V6l9-4Zm0 4.1v11.7c3.1-1.2 5.3-4.2 5.8-7.1L12 8.2V6.1Zm-5.8 3.1c.2 1.2.6 2.4 1.2 3.5l4.6-2v-2l-5.8-2.5v3Z"/></svg>
                </span>
                <span>Campus<span class="text-primary">Find</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="lost-items.php">Lost Items</a></li>
                    <li class="nav-item"><a class="nav-link active" href="found-items.php">Found Items</a></li>
                    <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-primary rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <span class="me-1">+</span> Report Found
                    </button>
                    <button class="avatar-button" aria-label="Open profile">JD</button>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="container-xl">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="eyebrow">FOUND ITEMS</p>
                        <h1>Help belongings find their way home.</h1>
                        <p class="hero-copy">Found something on campus? Report it here so its owner can locate it quickly.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button class="btn btn-light btn-lg report-hero-btn" data-bs-toggle="modal" data-bs-target="#reportModal">
                            <span class="plus-icon">+</span> Report a Found Item
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-xl py-4 py-lg-5">
            <div class="filter-card">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label" for="searchInput">Search found items</label>
                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 21-4.35-4.35m1.35-5.15a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                            <input id="searchInput" type="search" class="form-control" placeholder="Search title, location, or description">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="categoryFilter">Category</label>
                        <select id="categoryFilter" class="form-select">
                            <option>All</option>
                            <option>Electronics</option>
                            <option>Books & Notes</option>
                            <option>Clothing</option>
                            <option>Bags</option>
                            <option>Keys & Cards</option>
                            <option>Jewelry</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="statusFilter">Status</label>
                        <select id="statusFilter" class="form-select">
                            <option>All</option>
                            <option>Available</option>
                            <option>Claimed</option>
                            <option>Returned</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="clearFilters" class="btn btn-outline-secondary w-100">Clear filters</button>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                <h2 class="section-title mb-0"><span id="itemCount">0</span> Found Items</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="view-label">View</span>
                    <button id="gridView" class="view-button active" aria-label="Grid view">
                        <svg viewBox="0 0 24 24"><path d="M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z"/></svg>
                    </button>
                    <button id="listView" class="view-button" aria-label="List view">
                        <svg viewBox="0 0 24 24"><path d="M9 6h11M9 12h11M9 18h11M4 6h1M4 12h1M4 18h1"/></svg>
                    </button>
                </div>
            </div>

            <div id="itemsGrid" class="row g-4" aria-live="polite"></div>
            <div id="emptyState" class="empty-state d-none">
                <div class="empty-icon">⌕</div>
                <h3>No found items yet</h3>
                <p>Try changing your filters or report the item you found.</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reportModal">Report Found Item</button>
            </div>
        </section>
    </main>

    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <p class="modal-eyebrow mb-1">Found Item</p>
                        <h2 class="modal-title fs-4" id="reportModalTitle">Report an item you found</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="foundItemForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div id="formAlert" class="alert d-none" role="alert"></div>
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label" for="title">Item title *</label>
                                <input id="title" name="title" class="form-control" maxlength="120" placeholder="e.g. Silver Samsung phone" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="category">Category *</label>
                                <select id="category" name="category" class="form-select" required>
                                    <option value="">Select category</option>
                                    <option>Electronics</option>
                                    <option>Books & Notes</option>
                                    <option>Clothing</option>
                                    <option>Bags</option>
                                    <option>Keys & Cards</option>
                                    <option>Jewelry</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label" for="location">Where was it found? *</label>
                                <input id="location" name="location" class="form-control" maxlength="160" placeholder="Building or area" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="foundDate">Date found *</label>
                                <input id="foundDate" name="found_date" type="date" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="description">Description *</label>
                                <textarea id="description" name="description" class="form-control" rows="4" maxlength="2000" placeholder="Describe color, brand, markings, and condition..." required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="image">Photo <span class="optional">(optional)</span></label>
                                <div class="upload-box">
                                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                                    <div class="upload-content">
                                        <div class="upload-icon">
                                            <svg viewBox="0 0 24 24"><path d="M12 16V4m0 0L7 9m5-5 5 5M5 20h14"/></svg>
                                        </div>
                                        <div><strong>Choose a photo</strong><small>JPG, PNG or WEBP · Max 5 MB</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button id="submitFoundItem" type="submit" class="btn btn-primary px-4">Submit Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="appToast" class="toast" role="status" aria-live="polite" aria-atomic="true">
            <div class="toast-body d-flex align-items-center gap-2">
                <span id="toastIcon" class="toast-icon">✓</span>
                <span id="toastMessage"></span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/found-items.js"></script>
</body>
</html>
