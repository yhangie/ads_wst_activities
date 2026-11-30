let students = [];

const list = document.getElementById("list");
const status = document.getElementById("status");
const message = document.getElementById("message");

const allBtn = document.getElementById("allBtn");
const passingBtn = document.getElementById("passingBtn");
const refreshBtn = document.getElementById("refreshBtn");
const form = document.getElementById("studentForm");

/* RENDER FUNCTION */
function render(rows) {
    list.textContent = "";

    rows.forEach(student => {
        const li = document.createElement("li");

        if (student.score < 75) {
            li.classList.add("failing");
        }

        const text = document.createElement("span");
        text.textContent = `${student.name} — ${student.score}%`;

        const deleteBtn = document.createElement("button");
        deleteBtn.textContent = "Delete";
        deleteBtn.className = "delete-btn";
        deleteBtn.dataset.id = student.id;

        li.append(text, deleteBtn);
        list.appendChild(li);
    });
}

/* LOAD JSON DATA */
async function loadStudents() {
    try {
        refreshBtn.disabled = true;
        status.textContent = "Loading...";

        const response = await fetch("students.json");

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        students = await response.json();

        render(students);

        status.textContent = "";
    }
    catch (error) {
        console.error(error);

        status.textContent =
            "Unable to load student records. Please try again.";
    }
    finally {
        refreshBtn.disabled = false;
    }
}

/* SHOW ALL */
allBtn.addEventListener("click", () => {
    render(students);
});

/* SHOW PASSING ONLY */
passingBtn.addEventListener("click", () => {
    const passingStudents = students.filter(
        student => student.score >= 75
    );

    render(passingStudents);
});

/* ADD STUDENT */
form.addEventListener("submit", (event) => {
    event.preventDefault();

    const nameInput = document.getElementById("name");
    const scoreInput = document.getElementById("score");

    const name = nameInput.value.trim();
    const score = Number(scoreInput.value);

    if (name === "") {
        message.textContent =
            "Student name cannot be empty.";
        return;
    }

    if (Number.isNaN(score)) {
        message.textContent =
            "Please enter a valid numeric score.";
        return;
    }

    message.textContent = "";

    const newStudent = {
        id: Date.now(),
        name: name,
        score: score
    };

    students.push(newStudent);

    render(students);

    form.reset();
});

/* EVENT DELEGATION FOR DELETE */
list.addEventListener("click", (event) => {

    if (!event.target.classList.contains("delete-btn")) {
        return;
    }

    const studentId = Number(
        event.target.dataset.id
    );

    students = students.filter(student =>
        student.id !== studentId
    );

    render(students);
});

/* REFRESH BUTTON */
refreshBtn.addEventListener("click", loadStudents);

/* INITIAL LOAD */
loadStudents();