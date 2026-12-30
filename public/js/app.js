$(function () {
    function load() {
        $("#error").addClass("d-none");
        $("#result").addClass("d-none");
        $("#loading").removeClass("d-none");

        $.ajax({
            url: "api/holidays.php",           // relative URL: works locally and live
            data: { country: $("#country").val(), year: $("#year").val() },
            dataType: "json",
            success: function (data) {
                const rows = $("#holiday-rows").empty();
                data.holidays.forEach(function (h) {
                    $("<tr>")
                        .append($("<td>").text(h.date))
                        .append($("<td>").text(h.weekday))
                        .append($("<td>").text(h.name))
                        .append($("<td>").text(h.local))
                        .appendTo(rows);
                });
                $("#next").text(data.next
                    ? "Next holiday: " + data.next.name + " on " + data.next.date + " (" + data.next.weekday + ")"
                    : data.count + " public holidays in " + data.year + ".");
                $("#result").removeClass("d-none");
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.error : "Request failed.";
                $("#error").text(msg).removeClass("d-none");
            },
            complete: function () {
                $("#loading").addClass("d-none");
            }
        });
    }

    $("#search-form").on("submit", function (event) {
        event.preventDefault();
        load();
    });

    load();
});