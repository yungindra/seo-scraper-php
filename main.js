$(function(){
    let crawling = false;
    let paused = false;

    $("#crawlForm").submit(function(e){
        e.preventDefault();
        if (crawling) return;
        crawling = true;
        paused = false;
        $("#pauseBtn").text("Pause").show();
        $("#exportBtn").hide();
        $("#resultsTable tbody").empty();
        updateProgress(0);

        function doCrawl(){
            if (paused) {
                // Jangan kirim request kalau sedang pause
                setTimeout(doCrawl, 500);
                return;
            }

            $.post("crawl.php", $(e.target).serialize(), function(res){
                let data = JSON.parse(res);
                updateProgress(data.progress);
                renderTable(data.data);
                if (!data.done) {
                    setTimeout(doCrawl, 500);
                } else {
                    crawling = false;
                    $("#pauseBtn").hide();
                    $("#exportBtn").show();
                }
            });
        }
        doCrawl();
    });

    $("#pauseBtn").click(function(){
        paused = !paused;
        $(this).text(paused ? "Resume" : "Pause");
    });

    $("#resetBtn").click(function(){
        $.get("reset.php", function(){
            crawling = false;
            paused = false;
            $("#resultsTable tbody").empty();
            updateProgress(0);
            $("#pauseBtn").hide();
            $("#exportBtn").hide();
        });
    });

    function updateProgress(val){
        $(".progress-bar").css("width", val + "%").text(Math.floor(val) + "%");
    }

    function renderTable(rows){
        let tbody = $("#resultsTable tbody");
        tbody.empty();
        rows.forEach(r => {
            tbody.append(`
                <tr>
                    <td><a href="${r.url}" target="_blank">${r.url}</a></td>
                    <td>${r.h1}</td>
                    <td>${r.h2}</td>
                    <td>${r.h3}</td>
                    <td>${r.meta}</td>
                </tr>
            `);
        });
    }
});
