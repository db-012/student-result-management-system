const form = document.getElementById("resultForm");
const tableBody = document.querySelector("#resultTable tbody");

// Load saved results from localStorage
let results = JSON.parse(localStorage.getItem("results")) || [];

const displayResults = () => {
  tableBody.innerHTML = "";
  results.forEach((res) => {
    const row = `
      <tr>
        <td>${res.rollNo}</td>
        <td>${res.name}</td>
        <td>${res.m1}</td>
        <td>${res.m2}</td>
        <td>${res.m3}</td>
        <td>${res.total}</td>
        <td>${res.percent}%</td>
        <td>${res.grade}</td>
      </tr>`;
    tableBody.innerHTML += row;
  });
};

const calculateGrade = (percent) => {
  if (percent >= 90) return "A+";
  else if (percent >= 75) return "A";
  else if (percent >= 60) return "B";
  else if (percent >= 50) return "C";
  else return "Fail";
};

form.addEventListener("submit", (e) => {
  e.preventDefault();

  const rollNo = document.getElementById("rollNo").value.trim();
  const name = document.getElementById("name").value.trim();
  const m1 = parseInt(document.getElementById("marks1").value);
  const m2 = parseInt(document.getElementById("marks2").value);
  const m3 = parseInt(document.getElementById("marks3").value);

  const total = m1 + m2 + m3;
  const percent = ((total / 300) * 100).toFixed(2);
  const grade = calculateGrade(percent);

  const result = { rollNo, name, m1, m2, m3, total, percent, grade };
  results.push(result);

  // Save to localStorage
  localStorage.setItem("results", JSON.stringify(results));

  displayResults();
  form.reset();
});

displayResults();
