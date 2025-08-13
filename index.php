<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SEO Scraper PHP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="main.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="mb-4">SEO Scraper PHP</h1>
    <form id="crawlForm" class="mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Website URL</label>
                <input type="url" name="website" class="form-control" placeholder="https://example.com" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Keyword Filter</label>
                <input type="text" name="keyword" class="form-control" placeholder="optional">
            </div>
            <div class="col-md-3">
                <label class="form-label">By Folder</label>
                <input type="text" name="byfolder" class="form-control" placeholder="/blog/">
            </div>
            <div class="col-md-2">
                <label class="form-label">Max Pages</label>
                <input type="number" name="maxPages" class="form-control" value="3" min="1">
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Start</button>
            <button type="button" class="btn btn-warning" id="pauseBtn" style="display:none;">Pause</button>
            <a href="export.php" class="btn btn-success" id="exportBtn" style="display:none;">Export</a>
            <button type="button" class="btn btn-danger" id="resetBtn">Reset</button>
        </div>
    </form>

    <div class="progress mb-4" style="height: 20px;">
        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="resultsTable">
            <thead>
                <tr>
                    <th>URL</th>
                    <th>H1</th>
                    <th>H2</th>
                    <th>H3</th>
                    <th>Meta Description</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

</body>
</html>
