document.addEventListener("DOMContentLoaded", function () {
    "use strict";
    const section = document.getElementById("belgrade-weather");
    if (!section) return;

    const status = section.querySelector("[data-weather-status]");
    const content = section.querySelector("[data-weather-content]");
    const retry = section.querySelector("[data-weather-retry]");
    const number = new Intl.NumberFormat("sr-Latn-RS", { maximumFractionDigits: 0 });
    const dateFormat = new Intl.DateTimeFormat("sr-Latn-RS", { weekday: "short", day: "numeric", month: "numeric" });
    const descriptions = {
        0: "Vedro", 1: "Pretežno vedro", 2: "Delimično oblačno", 3: "Oblačno",
        45: "Magla", 48: "Magla sa injem", 51: "Slaba rosulja", 53: "Rosulja", 55: "Jaka rosulja",
        56: "Ledena rosulja", 57: "Jaka ledena rosulja", 61: "Slaba kiša", 63: "Kiša", 65: "Jaka kiša",
        66: "Ledena kiša", 67: "Jaka ledena kiša", 71: "Slab sneg", 73: "Sneg", 75: "Jak sneg",
        77: "Zrnast sneg", 80: "Slabi pljuskovi", 81: "Pljuskovi", 82: "Jaki pljuskovi",
        85: "Snežni pljuskovi", 86: "Jaki snežni pljuskovi", 95: "Grmljavina",
        96: "Grmljavina sa gradom", 99: "Jaka grmljavina sa gradom"
    };
    function describe(code) {
        return descriptions[code] || "Promenljivo";
    }
    function value(selector, text) {
        section.querySelector(selector).textContent = text;
    }

    async function loadWeather() {
        retry.hidden = true;
        retry.disabled = true;
        content.hidden = true;
        status.hidden = false;
        status.textContent = "Učitavamo vremensku prognozu…";
        section.setAttribute("aria-busy", "true");
        const controller = new AbortController();
        const timeout = setTimeout(function () { controller.abort(); }, 8000);
        try {
            const url = new URL("https://api.open-meteo.com/v1/forecast");
            url.search = new URLSearchParams({
                latitude: "44.8125", longitude: "20.4612",
                current: "temperature_2m,apparent_temperature,weather_code,wind_speed_10m",
                daily: "weather_code,temperature_2m_max,temperature_2m_min",
                timezone: "Europe/Belgrade", temperature_unit: "celsius", wind_speed_unit: "kmh", forecast_days: "3"
            }).toString();
            // Samo fiksna lokacija Beograda; ne šalju se formulari, cookies ni korisnikova lokacija.
            const response = await fetch(url.toString(), {
                signal: controller.signal, credentials: "omit", referrerPolicy: "no-referrer"
            });
            if (!response.ok) throw new Error("Weather service unavailable");
            const data = await response.json();
            const current = data.current;
            const daily = data.daily;
            const metrics = ["temperature_2m", "apparent_temperature", "weather_code", "wind_speed_10m"];
            if (!current || !metrics.every(function (key) { return Number.isFinite(current[key]); })
                || typeof current.time !== "string"
                || !daily || !["time", "weather_code", "temperature_2m_max", "temperature_2m_min"].every(function (key) {
                    return Array.isArray(daily[key]) && daily[key].length >= 3;
                })) throw new Error("Invalid weather data");

            const cards = document.createDocumentFragment();
            daily.time.slice(0, 3).forEach(function (date, index) {
                if (!/^\d{4}-\d{2}-\d{2}$/.test(date)
                    || !Number.isFinite(daily.weather_code[index])
                    || !Number.isFinite(daily.temperature_2m_min[index])
                    || !Number.isFinite(daily.temperature_2m_max[index])) throw new Error("Invalid forecast");
                const day = new Date(date + "T12:00:00");
                if (!Number.isFinite(day.getTime())) throw new Error("Invalid forecast date");
                const card = document.createElement("article");
                card.className = "weather-day";
                const title = document.createElement("h3");
                title.textContent = index === 0 ? "Danas" : dateFormat.format(day);
                const condition = document.createElement("p");
                condition.textContent = describe(daily.weather_code[index]);
                const temperatures = document.createElement("strong");
                temperatures.textContent = number.format(daily.temperature_2m_min[index]) + "° / "
                    + number.format(daily.temperature_2m_max[index]) + "°C";
                card.append(title, condition, temperatures);
                cards.appendChild(card);
            });
            value("[data-weather-temperature]", number.format(current.temperature_2m) + "°C");
            value("[data-weather-description]", describe(current.weather_code));
            value("[data-weather-feels]", number.format(current.apparent_temperature) + "°C");
            value("[data-weather-wind]", number.format(current.wind_speed_10m) + " km/h");
            // API vreme je već u vremenskoj zoni Europe/Belgrade.
            value("[data-weather-updated]", "Podaci za " + current.time.slice(8, 10) + "."
                + current.time.slice(5, 7) + ". u " + current.time.slice(11, 16) + " · vreme u Beogradu");
            section.querySelector("[data-weather-days]").replaceChildren(cards);
            content.hidden = false;
            status.hidden = true;
        } catch (_) {
            status.textContent = "Prognoza trenutno nije dostupna. Možeš da nastaviš sa pregledom sajta ili pokušaš ponovo.";
            retry.hidden = false;
        } finally {
            clearTimeout(timeout);
            retry.disabled = false;
            section.setAttribute("aria-busy", "false");
        }
    }
    retry.addEventListener("click", loadWeather);
    loadWeather();
});
