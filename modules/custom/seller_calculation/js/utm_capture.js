
(function () {
    function getQueryParam(name) {
        const params = new URLSearchParams(window.location.search);
        return params.get(name);
    }

    function setCookie(name, value, days) {
        if (value) {
            let expires = "";
            if (days) {
                let date = new Date();
                date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + value + expires + "; path=/";
        }
    }

    setCookie("utm_source", getQueryParam("utm_source"), 30);
    setCookie("utm_medium", getQueryParam("utm_medium"), 30);
    setCookie("utm_campaign", getQueryParam("utm_campaign"), 30);
})();
