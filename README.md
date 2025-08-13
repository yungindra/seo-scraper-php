# SEO Scraper (PHP)

Project sederhana untuk scraping SEO tanpa database. Tools yang diambil:
- PHP 8+
- cURL (direkomendasikan) atau allow_url_fopen
- Browser modern untuk frontend (AJAX)


Fitur:
- Input: Website URL, Keyword, Mode (by keyword / by folder)
- Crawl maksimal N halaman (configurable)
- Ambil: URL, H1, H2, H3, Meta description
- Tampilkan hasil sebagai tabel HTML, bisa export CSV
- Rate limit / delay antar request untuk mengurangi blok