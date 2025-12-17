// --- 1. Оголошення змінних і URL ---
const contentTabs = document.querySelectorAll('.tab-content');

const typesUrl = `../api/types.php`;
const typesTableBody = document.querySelector('#typeTable tbody');
const typesForm = document.getElementById('typeForm');

const purposeUrl = `../api/purpose.php`;
const purposeTableBody = document.querySelector('#purposeTable tbody');
const purposeForm = document.getElementById('purposeForm');

const propertiesUrl = `../api/properties.php`;
const propertiesTableBody = document.querySelector('#propertyTable tbody');
const propertiesForm = document.getElementById('propertyForm');

const oilsUrl = `../api/oils.php`;
const oilsTableBody = document.querySelector('#oilTable tbody');
const oilsForm = document.getElementById('oilForm');

const loginForm = document.getElementById('loginForm');
const profileUrl = `../api/profile.php`;

// Випадаючі списки у формі Олій
const typeDropdown = document.querySelector('#oilForm select[name="oilTypeid"]');
const purposeDropdown = document.querySelector('#oilForm select[name="purposeid"]');

// --- 2. Перевірка логіну ---
function getLoginInfo() {
    fetch(profileUrl)
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (!data.login) {
                document.getElementById('loginContainer').style.display = 'block';
                document.getElementById('contentContainer').style.display = 'none';
            } else {
                document.getElementById('loginContainer').style.display = 'none';
                document.getElementById('contentContainer').style.display = 'block';
                // Завантажуємо всі таблиці
                displayTypes();
                displayPurpose();
                displayProperties();
                displayOils();
            }
        })
        .catch(error => console.error('Error:', error));
}

// --- 3. Перемикання вкладок ---
function showContentTab(target) {
    for (let i = 0; i < contentTabs.length; i++) {
        contentTabs[i].style.display = 'none';
    }
    document.querySelector(target).style.display = 'block';
}

// Показуємо першу вкладку за замовчуванням (Типи)
showContentTab('#typeContent');

// --- 4. Функції відображення (Display) ---

function displayTypes() {
    fetch(typesUrl)
        .then(response => response.json())
        .then(data => {
            let types = data.types;
            let content = ``;
            let dropDownOptions = ``;
            for (let i = 0; i < types.length; i++) {
                // Опції для селекта
                dropDownOptions += `<option value="${types[i].id}">${types[i].name}</option>`;
                // Рядки таблиці
                content += `<tr>
                    <td>${types[i].id}</td>
                    <td>${types[i].name}</td>
                    <td>
                        <a class="btn btn-warning edit-type-btn" data-id="${types[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-type-btn" data-id="${types[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
            }
            if (typeDropdown) typeDropdown.innerHTML = dropDownOptions;
            typesTableBody.innerHTML = content;
        });
}

function displayPurpose() {
    fetch(purposeUrl)
        .then(response => response.json())
        .then(data => {
            let purpose = data.purpose;
            let content = ``;
            let dropDownOptions = ``;
            for (let i = 0; i < purpose.length; i++) {
                dropDownOptions += `<option value="${purpose[i].id}">${purpose[i].name}</option>`;
                content += `<tr>
                    <td>${purpose[i].id}</td>
                    <td>${purpose[i].name}</td>
                    <td>
                        <a class="btn btn-warning edit-purpose-btn" data-id="${purpose[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-purpose-btn" data-id="${purpose[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
            }
            if (purposeDropdown) purposeDropdown.innerHTML = dropDownOptions;
            purposeTableBody.innerHTML = content;
        });
}

function displayProperties() {
    fetch(propertiesUrl)
        .then(response => response.json())
        .then(data => {
            let properties = data.properties;
            let content = ``;
            let inputsContent = ``;
            for (let i = 0; i < properties.length; i++) {
                content += `<tr>
                    <td>${properties[i].id}</td>
                    <td>${properties[i].name}</td>
                    <td>${properties[i].units}</td>
                    <td>
                        <a class="btn btn-warning edit-property-btn" data-id="${properties[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-property-btn" data-id="${properties[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
                
                // Генеруємо поля вводу для форми Олій (ВАЖЛИВО: name="prop-ID")
                inputsContent += `<div class="mb-2">
                    <label class="form-label small">${properties[i].name} (${properties[i].units})</label>
                    <input type="text" class="form-control prop-input" name="prop-${properties[i].id}"/>
                </div>`;
            }
            propertiesTableBody.innerHTML = content;
            document.getElementById('propertiesInputContainer').innerHTML = inputsContent;
        });
}

function displayOils() {
    fetch(oilsUrl)
        .then(response => response.json())
        .then(data => {
            let oils = data.oils || [];
            let content = ``;
            for (let i = 0; i < oils.length; i++) {
                // Формуємо список характеристик для таблиці
                let propertiesContent = ``;
                if (oils[i].properties) {
                    for (let j = 0; j < oils[i].properties.length; j++) {
                        let prop = oils[i].properties[j];
                        // Перевірка на пусті значення
                        if (prop.value && prop.value.toString().trim() !== "") {
                            propertiesContent += `${prop.name}: ${prop.value} ${prop.units} <br>`;
                        }
                    }
                }
                content += `<tr>
                    <td>${oils[i].id}</td>
                    <td>${oils[i].commonName}</td>
                    <td>${oils[i].oilTypename}</td>
                    <td>${oils[i].purposename}</td>
                    <td>${propertiesContent}</td>
                    <td>
                        <a class="btn btn-warning edit-oil-btn" data-id="${oils[i].id}" href="#">Редагувати</a>
                        <a class="btn btn-danger delete-oil-btn" data-id="${oils[i].id}" href="#">Видалити</a>
                    </td>
                </tr>`;
            }
            oilsTableBody.innerHTML = content;
        });
}

// --- 5. Обробка кліків (Редагування та Видалення) ---
// Це ГЛОБАЛЬНИЙ обробник, як у прикладі SunScreens

document.addEventListener('click', function(event) {
    
    // === ТИПИ ===
    if (event.target.classList.contains('delete-type-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(typesUrl + `?id=` + id, { method: 'DELETE' })
            .then(() => displayTypes());

    } else if (event.target.classList.contains('edit-type-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(typesUrl + `?id=` + id)
            .then(res => res.json())
            .then(data => {
                document.querySelector('#typeForm input[name="name"]').value = data.name;
                document.querySelector('#typeForm input[name="id"]').value = data.id;
            });
    }
    
    // === ПРИЗНАЧЕННЯ ===
    else if (event.target.classList.contains('delete-purpose-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(purposeUrl + `?id=` + id, { method: 'DELETE' })
            .then(() => displayPurpose());

    } else if (event.target.classList.contains('edit-purpose-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(purposeUrl + `?id=` + id)
            .then(res => res.json())
            .then(data => {
                document.querySelector('#purposeForm input[name="name"]').value = data.name;
                document.querySelector('#purposeForm input[name="id"]').value = data.id;
            });
    }

    // === ВЛАСТИВОСТІ (Properties) ===
    else if (event.target.classList.contains('delete-property-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(propertiesUrl + `?id=` + id, { method: 'DELETE' })
            .then(() => displayProperties());

    } else if (event.target.classList.contains('edit-property-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(propertiesUrl + `?id=` + id)
            .then(res => res.json())
            .then(data => {
                document.querySelector('#propertyForm input[name="units"]').value = data.units;
                document.querySelector('#propertyForm input[name="name"]').value = data.name;
                document.querySelector('#propertyForm input[name="id"]').value = data.id;
            });
    }

    // === ОЛІЇ (Основна частина) ===
    else if (event.target.classList.contains('delete-oil-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');
        fetch(oilsUrl + `?id=` + id, { method: 'DELETE' })
            .then(() => displayOils());

    } else if (event.target.classList.contains('edit-oil-btn')) {
        event.preventDefault();
        let id = event.target.getAttribute('data-id');

        fetch(oilsUrl + `?id=` + id)
            .then(res => res.json())
            .then(oil => {
                // 1. Заповнюємо основні поля
                document.querySelector('#oilForm input[name="commonName"]').value = oil.commonName;
                document.querySelector('#oilForm input[name="id"]').value = oil.id;

                // 2. Заповнюємо Select-и (використовуємо oilTypeid з бази)
                let typeSel = document.querySelector('#oilForm select[name="oilTypeid"]');
                if (typeSel && oil.oilTypeid) typeSel.value = oil.oilTypeid;

                let purpSel = document.querySelector('#oilForm select[name="purposeid"]');
                if (purpSel && oil.purposeid) purpSel.value = oil.purposeid;

                // 3. Спочатку очищаємо всі поля характеристик
                let allPropInputs = document.querySelectorAll('.prop-input');
                allPropInputs.forEach(input => input.value = '');

                // 4. Заповнюємо характеристики (якщо вони є)
                if (oil.properties) {
                    for (let i = 0; i < oil.properties.length; i++) {
                        // Отримуємо ID (враховуючи різні варіанти написання в базі)
                        let propId = oil.properties[i].propertyid || oil.properties[i].property_id || oil.properties[i].id;
                        let val = oil.properties[i].value;

                        // Шукаємо інпут (name="prop-ID")
                        let input = document.querySelector(`#oilForm input[name="prop-${propId}"]`);
                        if (input) {
                            input.value = val;
                        }
                    }
                }
            });
    }

    // === НАВІГАЦІЯ ===
    else if (event.target.classList.contains('nav-btn')) {
        event.preventDefault();
        if (event.target.id == 'logoutBtn') {
            fetch(profileUrl + '?action=logout')
                .then(res => res.json())
                .then(() => getLoginInfo());
        } else {
            showContentTab(event.target.getAttribute('data-target'));
        }
    }
});


// --- 6. Обробка форм (Збереження - Submit) ---

// Форма Типів
typesForm.addEventListener("submit", function(event) {
    event.preventDefault();
    submitSimpleForm(typesUrl, typesForm, displayTypes);
});

// Форма Призначень
purposeForm.addEventListener("submit", function(event) {
    event.preventDefault();
    submitSimpleForm(purposeUrl, purposeForm, displayPurpose);
});

// Форма Властивостей
propertiesForm.addEventListener("submit", function(event) {
    event.preventDefault();
    submitSimpleForm(propertiesUrl, propertiesForm, displayProperties);
});

// Форма Олій (Складна)
oilsForm.addEventListener("submit", function(event) {
    event.preventDefault();

    // Збираємо характеристики
    let propInputs = document.querySelectorAll('.prop-input');
    let inputValuesArray = {};
    for (let i = 0; i < propInputs.length; i++) {
        inputValuesArray[propInputs[i].getAttribute('name')] = propInputs[i].value;
    }

    // Збираємо основний об'єкт
    const dataToSend = {
        commonName: document.querySelector('#oilForm input[name="commonName"]').value,
        oilTypeid: document.querySelector('#oilForm select[name="oilTypeid"]').value, // Select
        purposeid: document.querySelector('#oilForm select[name="purposeid"]').value, // Select
        id: document.querySelector('#oilForm input[name="id"]').value,
        ...inputValuesArray // Розгортаємо характеристики
    };

    let options = {
        method: dataToSend['id'] ? 'UPDATE' : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dataToSend)
    };

    fetch(oilsUrl, options)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error!`);
            oilsForm.reset();
            document.querySelector('#oilForm input[name="id"]').value = ''; // Чистимо ID
            displayOils(); // Оновлюємо таблицю
        });
});

// Форма Логіну
loginForm.addEventListener("submit", function(event) {
    event.preventDefault();
    const dataToSend = {
        login: document.querySelector('#loginForm input[name="login"]').value,
        password: document.querySelector('#loginForm input[name="password"]').value
    };
    fetch(profileUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dataToSend)
    })
    .then(res => res.json())
    .then(data => {
        if (!data.login) {
            document.getElementById('loginError').innerHTML = 'Неправильний логін або пароль';
        } else {
            getLoginInfo();
            document.getElementById('loginError').innerHTML = '';
        }
    });
});


// Допоміжна функція для простих форм (Типи, Призначення, Властивості)
function submitSimpleForm(url, form, refreshCallback) {
    const formData = new FormData(form);
    const dataToSend = Object.fromEntries(formData.entries());

    let options = {
        method: dataToSend['id'] ? 'UPDATE' : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dataToSend)
    };

    fetch(url, options)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error!`);
            form.reset();
            // Знаходимо прихований інпут ID і чистимо його
            let idInput = form.querySelector('input[name="id"]');
            if (idInput) idInput.value = '';
            refreshCallback();
        });
}

// Запуск при завантаженні
getLoginInfo();