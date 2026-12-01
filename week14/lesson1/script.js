// Shared State: Single Source of Truth for Both Charts
let chartData = [45, 82, 30, 95, 64];


// TASK 2A: Draw Five Distinct Primitives on Canvas
function drawPrimitives() {
  const canvas = document.getElementById("shapes-canvas");
  const ctx = canvas.getContext("2d");

  ctx.clearRect(0, 0, canvas.width, canvas.height);

  // 1. Filled rectangle
  ctx.fillStyle = "#2563eb";
  ctx.fillRect(24, 35, 75, 60);

  // 2. Outlined rectangle
  ctx.strokeStyle = "#dc2626";
  ctx.lineWidth = 3;
  ctx.strokeRect(120, 35, 75, 60);

  // 3. Circle via arc
  ctx.beginPath();
  ctx.arc(255, 65, 32, 0, Math.PI * 2);
  ctx.fillStyle = "#16a34a";
  ctx.fill();

  // 4. Triangle via path (note beginPath() isolates it from the circle)
  ctx.beginPath();
  ctx.moveTo(350, 32);
  ctx.lineTo(390, 96);
  ctx.lineTo(310, 96);
  ctx.closePath();
  ctx.fillStyle = "#f59e0b";
  ctx.fill();

  // 5. Text label
  ctx.fillStyle = "#0f172a";
  ctx.font = "600 15px system-ui, sans-serif";
  ctx.textAlign = "center";
  ctx.fillText("Five Distinct Canvas Primitives", canvas.width / 2, 165);
}

// TASK 2B: Canvas Bar Chart (Standing on Bottom Baseline)
function drawCanvasBarChart(data) {
  const canvas = document.getElementById("chart-canvas");
  const ctx = canvas.getContext("2d");

  // Full clear before every redraw
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  const baselineY = 190;
  const maxBarHeight = 140;
  const maxValue = 100;
  const barWidth = 48;
  const gap = 24;
  const startX = 42;

  // Baseline axis
  ctx.beginPath();
  ctx.moveTo(24, baselineY);
  ctx.lineTo(canvas.width - 24, baselineY);
  ctx.strokeStyle = "#64748b";
  ctx.lineWidth = 2;
  ctx.stroke();

  ctx.font = "600 13px system-ui, sans-serif";
  ctx.textAlign = "center";

  data.forEach((value, index) => {
    const barHeight = (value / maxValue) * maxBarHeight;
    const x = startX + index * (barWidth + gap);
    // Subtraction from baselineY anchors the bar to the bottom edge
    const y = baselineY - barHeight;

    ctx.fillStyle = "#2563eb";
    ctx.fillRect(x, y, barWidth, barHeight);

    ctx.fillStyle = "#1e293b";
    ctx.fillText(String(value), x + barWidth / 2, y - 8);
  });
}

// TASK 3: Rebuild Identical Bar Chart in SVG
function renderSvgBarChart(data) {
  const svg = document.getElementById("chart-svg");
  const svgNS = "http://www.w3.org/2000/svg";
  const output = document.getElementById("bar-click-output");

  // Preserve <title> while clearing previous bars/labels
  const titleEl = svg.querySelector("title");
  svg.innerHTML = "";
  if (titleEl) svg.appendChild(titleEl);

  const baselineY = 190;
  const maxBarHeight = 140;
  const maxValue = 100;
  const barWidth = 48;
  const gap = 24;
  const startX = 42;

  // Baseline axis
  const axis = document.createElementNS(svgNS, "line");
  axis.setAttribute("x1", "24");
  axis.setAttribute("y1", String(baselineY));
  axis.setAttribute("x2", "396");
  axis.setAttribute("y2", String(baselineY));
  axis.setAttribute("class", "svg-axis");
  svg.appendChild(axis);

  data.forEach((value, index) => {
    const barHeight = (value / maxValue) * maxBarHeight;
    const x = startX + index * (barWidth + gap);
    const y = baselineY - barHeight;

    // Bar <rect>
    const rect = document.createElementNS(svgNS, "rect");
    rect.setAttribute("x", String(x));
    rect.setAttribute("y", String(y));
    rect.setAttribute("width", String(barWidth));
    rect.setAttribute("height", String(barHeight));
    rect.setAttribute("class", "svg-bar");

    // Direct DOM click listener — zero manual coordinate hit-testing needed
    rect.addEventListener("click", () => {
      svg.querySelectorAll(".svg-bar").forEach((b) => b.classList.remove("active"));
      rect.classList.add("active");
      output.textContent = `Clicked Bar #${index + 1} — Value: ${value}`;
    });

    svg.appendChild(rect);

    // Value label above bar
    const label = document.createElementNS(svgNS, "text");
    label.setAttribute("x", String(x + barWidth / 2));
    label.setAttribute("y", String(y - 8));
    label.setAttribute("class", "svg-label");
    label.textContent = String(value);
    svg.appendChild(label);
  });
}

// Initialization & Redraw Event
function renderAllCharts() {
  drawCanvasBarChart(chartData);
  renderSvgBarChart(chartData);
}

document.getElementById("redraw-btn").addEventListener("click", () => {
  chartData = Array.from({ length: 5 }, () => Math.floor(Math.random() * 91) + 10);
  document.getElementById("bar-click-output").textContent =
    "Data updated — click any bar to inspect its index and value.";
  renderAllCharts();
});

drawPrimitives();
renderAllCharts();