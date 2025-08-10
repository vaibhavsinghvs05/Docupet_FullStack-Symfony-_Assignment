document.addEventListener('DOMContentLoaded', function () {
  // --- find inputs published by Symfony or manual ---
  function findGenderHidden() {
    // prefer explicit id first
    let el = document.getElementById('gender-hidden');
    if (el) return el;
    // fallback: hidden input whose name ends with [gender] or contains 'gender'
    el = document.querySelector('input[type="hidden"][name$="[gender]"], input[type="hidden"][name*="gender"]');
    if (el) return el;
    // lastly, any input[name*="gender"]
    return document.querySelector('input[name$="[gender]"], input[name*="gender"]');
  }

  function findPetTypeSelect() {
    return document.getElementById('petType') || document.querySelector('select[name$="[petType]"], select[name*="petType"]');
  }

  function findBreedInput() {
    return document.querySelector('input[list="breeds-list"]') ||
           document.querySelector('input[name$="[breed]"], input[name*="breed"]');
  }

  function findIsDangerousCheckbox() {
    return document.getElementById('isDangerous') ||
           document.querySelector('input[type="checkbox"][name$="[isDangerous]"], input[type="checkbox"][name*="isDangerous"]');
  }

  // --- Elements ---
  const genderHidden = findGenderHidden();
  const genderButtons = Array.from(document.querySelectorAll('.gender-btn'));
  const petType = findPetTypeSelect();
  const breedInput = findBreedInput();
  const breedsList = document.getElementById('breeds-list') || (function(){
    const d = document.createElement('datalist'); d.id = 'breeds-list'; 
    // place after breed input if exists
    if (breedInput && breedInput.parentNode) breedInput.parentNode.appendChild(d);
    else document.body.appendChild(d);
    return d;
  })();
  const dangerTooltip = document.getElementById('danger-tooltip');
  const isDangerousCheckbox = findIsDangerousCheckbox();
  const dobField = document.getElementById('dob-field');
  const approxField = document.getElementById('approx-field');
  const dobYes = document.getElementById('dob-yes');
  const dobNo = document.getElementById('dob-no');

  // --- Data ---
  const dogBreeds = ['Labrador', 'Beagle', 'Poodle', 'Pitbull', 'Mastiff', 'Collie', 'German Shepherd', 'Golden Retriever'];
  const catBreeds = ['Siamese', 'Persian', 'Maine Coon', 'Ragdoll', 'Bengal', 'Sphynx'];
  const dangerousBreeds = ['pitbull', 'mastiff'];

  // --- Functions ---
  function populateList(items) {
    if (!breedsList) return;
    breedsList.innerHTML = '';
    items.forEach(i => {
      const opt = document.createElement('option');
      opt.value = i;
      breedsList.appendChild(opt);
    });
  }

  function checkDangerous(breed) {
    if (!dangerTooltip) return;
    if (!breed) {
      dangerTooltip.style.display = 'none';
      return;
    }
    const normalized = ('' + breed).trim().toLowerCase();
    if (dangerousBreeds.includes(normalized)) {
      dangerTooltip.style.display = 'block';
      if (isDangerousCheckbox) isDangerousCheckbox.checked = true;
    } else {
      dangerTooltip.style.display = 'none';
    }
  }

  function setGenderValue(g) {
    if (!genderHidden) return;
    genderHidden.value = g;
    // remove errors if there is any error found.
    const err = document.getElementById('gender-error');
    if (err) err.remove();
  }

  function markButtonActive(btn) {
    genderButtons.forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
  }

  function findButtonForGender(g) {
    if (!g) return null;
    return genderButtons.find(b => (b.dataset.gender || '').toLowerCase() === g.toLowerCase()) || null;
  }

  function showDobYes() {
    if (dobField) dobField.style.display = 'block';
    if (approxField) approxField.style.display = 'none';
    if (dobYes) { dobYes.classList.add('btn-primary'); dobYes.classList.remove('btn-outline-primary'); }
    if (dobNo) { dobNo.classList.remove('btn-primary'); dobNo.classList.add('btn-outline-primary'); }
  }

  function showDobNo() {
    if (dobField) dobField.style.display = 'none';
    if (approxField) approxField.style.display = 'block';
    if (dobNo) { dobNo.classList.add('btn-primary'); dobNo.classList.remove('btn-outline-primary'); }
    if (dobYes) { dobYes.classList.remove('btn-primary'); dobYes.classList.add('btn-outline-primary'); }
  }

  function showGenderError() {
    // Shows gender error in block
    const parent = genderButtons.length ? genderButtons[0].closest('.mb-3') : null;
    if (!parent) return;
    if (document.getElementById('gender-error')) return;
    const el = document.createElement('div');
    el.id = 'gender-error';
    el.className = 'text-danger mt-2';
    el.textContent = 'Please select a gender.';
    parent.appendChild(el);
  }

  // --- Setup event listeners ---

  // Gender buttons click
  if (genderButtons.length) {
    genderButtons.forEach(btn => {
      btn.addEventListener('click', function (e) {
        const g = this.dataset.gender || this.getAttribute('data-gender') || this.innerText;
        setGenderValue(g);
        markButtonActive(this);
      });
    });
  }

  // If hidden field already has a value on load (e.g., editing), mark button
  if (genderHidden && genderHidden.value) {
    const b = findButtonForGender(genderHidden.value);
    if (b) markButtonActive(b);
  }

  // PetType change -> according to petType it will populate breed datalist
  if (petType) {
    const initial = (petType.value || '').toLowerCase();
    if (initial === 'dog') populateList(dogBreeds);
    else if (initial === 'cat') populateList(catBreeds);
    else populateList([]);

    petType.addEventListener('change', function () {
      const v = (this.value || '').toLowerCase();
      if (v === 'dog') populateList(dogBreeds);
      else if (v === 'cat') populateList(catBreeds);
      else populateList([]);
      // clear breed input when type changes
      if (breedInput) breedInput.value = '';
      // it hides the tooltip
      if (dangerTooltip) dangerTooltip.style.display = 'none';
      if (isDangerousCheckbox) isDangerousCheckbox.checked = false;
    });
  }

  // Breed input -> check dangerous
  if (breedInput) {
    breedInput.addEventListener('input', function () {
      checkDangerous(this.value);
    });
    
    if (breedInput.value) checkDangerous(breedInput.value);
  }

  // DOB toggle
  if (dobYes) dobYes.addEventListener('click', showDobYes);
  if (dobNo) dobNo.addEventListener('click', showDobNo);
  // default show DOB
  if (dobField && approxField) {
    // if approxAge already has value, prefer No
    const approxInput = document.querySelector('input[name$="[approxAge]"], input[name*="approxAge"]');
    if (approxInput && approxInput.value) showDobNo();
    else showDobYes();
  }

  // Validate gender on form submit
  const formEl = document.querySelector('form');
  if (formEl) {
    formEl.addEventListener('submit', function (ev) {
      // If gender field exists and is empty -> it will prevent submission and show error
      if (genderHidden && (!genderHidden.value || genderHidden.value.trim() === '')) {
        ev.preventDefault();
        showGenderError();
        
        const first = genderButtons.length ? genderButtons[0] : genderHidden;
        if (first && typeof first.scrollIntoView === 'function') first.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
      }

    });
  }

});
