/* Biểu đồ doanh thu Canvas, không phụ thuộc CDN hay thư viện tải từ mạng. */
(function () {
    "use strict";

    const canvas = document.getElementById("revenue-chart");
    const source = document.getElementById("revenue-data");
    const tooltip = document.getElementById("revenue-tooltip");
    if (!canvas || !source || !tooltip) return;

    const data = JSON.parse(source.textContent);
    const ctx = canvas.getContext("2d");
    if (!ctx || !data.length) return;

    const currency = new Intl.NumberFormat("vi-VN", {
        style: "currency",
        currency: "VND",
        maximumFractionDigits: 0
    });

    let points = [];
    let selected = -1;

    function compact(value) {
        if (value >= 1000000000) return (value / 1000000000).toLocaleString("vi-VN") + " tỷ";
        if (value >= 1000000) return (value / 1000000).toLocaleString("vi-VN") + " tr";
        if (value >= 1000) return (value / 1000).toLocaleString("vi-VN") + " nghìn";
        return String(value);
    }

    function draw() {
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        if (!width || !height) return;

        const dpr = window.devicePixelRatio || 1;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, width, height);

        const left = width < 500 ? 62 : 87;
        const right = width - 18;
        const top = 18;
        const bottom = height - 35;
        const plotWidth = right - left;
        const plotHeight = bottom - top;
        const maxVal = Math.max(1000000, ...data.map(row => Number(row.value)));
        const rawStep = maxVal / 5;
        const power = Math.pow(10, Math.floor(Math.log10(rawStep)));
        const step = Math.ceil(rawStep / power) * power;
        const max = step * 5;

        ctx.font = (width < 500 ? "11px" : "13px") + " Segoe UI, Arial, sans-serif";
        ctx.fillStyle = "#617086";
        ctx.strokeStyle = "#e2e8f2";
        ctx.lineWidth = 1;
        ctx.textAlign = "right";
        ctx.textBaseline = "middle";

        for (let i = 0; i <= 5; i++) {
            const y = bottom - i * plotHeight / 5;
            ctx.beginPath();
            ctx.moveTo(left, y);
            ctx.lineTo(right, y);
            ctx.stroke();
            ctx.fillText(compact(i * step), left - 9, y);
        }

        points = data.map((row, index) => ({
            x: left + plotWidth * index / Math.max(1, data.length - 1),
            y: bottom - plotHeight * Number(row.value) / max
        }));

        function trace() {
            ctx.moveTo(points[0].x, points[0].y);
            for (let i = 1; i < points.length; i++) {
                const a = points[i - 1];
                const b = points[i];
                const dx = (b.x - a.x) / 2;
                ctx.bezierCurveTo(a.x + dx, a.y, b.x - dx, b.y, b.x, b.y);
            }
        }

        const fill = ctx.createLinearGradient(0, top, 0, bottom);
        fill.addColorStop(0, "rgba(43,131,238,.43)");
        fill.addColorStop(1, "rgba(43,131,238,.05)");

        ctx.beginPath();
        trace();
        ctx.lineTo(points[points.length - 1].x, bottom);
        ctx.lineTo(points[0].x, bottom);
        ctx.closePath();
        ctx.fillStyle = fill;
        ctx.fill();

        ctx.beginPath();
        trace();
        ctx.strokeStyle = "#2581e8";
        ctx.lineWidth = 3;
        ctx.stroke();

        ctx.fillStyle = "#617086";
        ctx.textBaseline = "top";
        ctx.textAlign = "center";
        const interval = width < 500 ? 7 : 5;
        points.forEach((point, index) => {
            if (index % interval === 0 || index === points.length - 1) {
                ctx.fillText(data[index].label, point.x, bottom + 11);
            }
            if (Number(data[index].value) > 0) {
                ctx.beginPath();
                ctx.arc(point.x, point.y, 3.5, 0, Math.PI * 2);
                ctx.fillStyle = "#2581e8";
                ctx.fill();
                ctx.fillStyle = "#617086";
            }
        });

        if (selected >= 0 && points[selected]) {
            const point = points[selected];
            ctx.strokeStyle = "#85a8d8";
            ctx.setLineDash([4, 4]);
            ctx.beginPath();
            ctx.moveTo(point.x, top);
            ctx.lineTo(point.x, bottom);
            ctx.stroke();
            ctx.setLineDash([]);
            ctx.beginPath();
            ctx.arc(point.x, point.y, 5, 0, Math.PI * 2);
            ctx.fillStyle = "#1764ed";
            ctx.fill();
        }
    }

    function select(index) {
        selected = Math.max(0, Math.min(data.length - 1, index));
        draw();
        const row = data[selected];
        tooltip.textContent = row.date + " · " + currency.format(row.value);
        tooltip.hidden = false;
        const point = points[selected];
        if (point) {
            tooltip.style.left = Math.max(4, Math.min(canvas.clientWidth - tooltip.offsetWidth - 4, point.x - tooltip.offsetWidth / 2)) + "px";
            tooltip.style.top = Math.max(0, point.y - 45) + "px";
        }
    }

    canvas.addEventListener("pointermove", event => {
        const x = event.clientX - canvas.getBoundingClientRect().left;
        let closest = 0;
        for (let i = 1; i < points.length; i++) {
            if (Math.abs(points[i].x - x) < Math.abs(points[closest].x - x)) closest = i;
        }
        select(closest);
    });

    function clear() {
        selected = -1;
        tooltip.hidden = true;
        draw();
    }

    canvas.addEventListener("pointerleave", clear);
    canvas.addEventListener("blur", clear);
    canvas.addEventListener("keydown", event => {
        if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
        event.preventDefault();
        select(selected < 0 ? 0 : selected + (event.key === "ArrowRight" ? 1 : -1));
    });

    if (typeof ResizeObserver !== "undefined") {
        new ResizeObserver(draw).observe(canvas);
    } else {
        window.addEventListener("resize", draw);
    }
    draw();
})();
