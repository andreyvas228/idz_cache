function showCacheMessage(resultId, fromCache) {
    let message = fromCache
        ? "<p><b>Результат взято з localStorage, без звернення до сервера.</b></p>"
        : "<p><b>Результат отримано з сервера та збережено в localStorage.</b></p>";

    document.getElementById(resultId).innerHTML =
        message + document.getElementById(resultId).innerHTML;
}

function loadWards() {
    let nurse = document.getElementById("nurse").value;
    let cacheKey = "wards_" + nurse;

    let cachedResult = localStorage.getItem(cacheKey);

    if (cachedResult) {
        document.getElementById("result1").innerHTML = cachedResult;
        showCacheMessage("result1", true);
        return;
    }

    let xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("result1").innerHTML = xhr.responseText;

            localStorage.setItem(cacheKey, xhr.responseText);

            showCacheMessage("result1", false);
        }
    };

    xhr.open(
        "GET",
        "wards_text.php?nurse=" + encodeURIComponent(nurse),
        true
    );

    xhr.send();
}

function loadNursesXml() {
    let department = document.getElementById("department").value;
    let cacheKey = "nurses_department_" + department;

    let cachedResult = localStorage.getItem(cacheKey);

    if (cachedResult) {
        document.getElementById("result2").innerHTML = cachedResult;
        showCacheMessage("result2", true);
        return;
    }

    let xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            let xml = xhr.responseXML;
            let nurses = xml.getElementsByTagName("nurse");

            let html = "<h3>Медсестри відділення " + department + "</h3>";
            html += "<table border='1'>";
            html += "<tr><th>Ім'я</th><th>Дата</th><th>Зміна</th></tr>";

            for (let i = 0; i < nurses.length; i++) {
                let name = nurses[i].getElementsByTagName("name")[0].textContent;
                let date = nurses[i].getElementsByTagName("date")[0].textContent;
                let shift = nurses[i].getElementsByTagName("shift")[0].textContent;

                html += "<tr>";
                html += "<td>" + name + "</td>";
                html += "<td>" + date + "</td>";
                html += "<td>" + shift + "</td>";
                html += "</tr>";
            }

            html += "</table>";

            document.getElementById("result2").innerHTML = html;

            localStorage.setItem(cacheKey, html);

            showCacheMessage("result2", false);
        }
    };

    xhr.open(
        "GET",
        "nurses_xml.php?department=" + encodeURIComponent(department),
        true
    );

    xhr.send();
}

function loadDutiesJson() {
    let shift = document.getElementById("shift").value;
    let cacheKey = "duties_shift_" + shift;

    let cachedResult = localStorage.getItem(cacheKey);

    if (cachedResult) {
        document.getElementById("result3").innerHTML = cachedResult;
        showCacheMessage("result3", true);
        return;
    }

    fetch("duties_json.php?shift=" + encodeURIComponent(shift))
        .then(response => response.json())
        .then(data => {
            let html = "<h3>Чергування у зміну: " + shift + "</h3>";
            html += "<table border='1'>";
            html += "<tr><th>Ім'я</th><th>Дата</th><th>Відділення</th><th>Палата</th></tr>";

            data.forEach(row => {
                html += "<tr>";
                html += "<td>" + row.name + "</td>";
                html += "<td>" + row.date + "</td>";
                html += "<td>" + row.department + "</td>";
                html += "<td>" + row.ward + "</td>";
                html += "</tr>";
            });

            html += "</table>";

            document.getElementById("result3").innerHTML = html;

            localStorage.setItem(cacheKey, html);

            showCacheMessage("result3", false);
        });
}