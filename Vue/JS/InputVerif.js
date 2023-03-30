function setInputFilter(textbox, inputFilter, errMsg) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
      textbox.addEventListener(event, function(e) {
        if (inputFilter(this.value)) {
          if (["keydown","mousedown"].indexOf(e.type) >= 0) {
            this.classList.remove("input-error");
            this.setCustomValidity("");
          }
          this.oldValue = this.value;
          this.oldSelectionStart = this.selectionStart;
          this.oldSelectionEnd = this.selectionEnd;
        } else if (this.hasOwnProperty("oldValue")) {
          this.classList.add("input-error");
          this.setCustomValidity(errMsg);
          this.reportValidity();
          this.value = this.oldValue;
          this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
        } else {
          this.value = "";
        }
      });
    });
  }

  function setBouton() {
    btnsubmit.style.backgroundColor = "grey";
    btnsubmit.disabled= true;
}



setInputFilter(document.getElementById("sNom"), function(value) {
  return /^([^0-9]*)$/i.test(value); }, "Doit utiliser des caractères latins");

setInputFilter(document.getElementById("sNom"), function(value) {
  return /^(?!\s*$).{1,}$/.test(value); }, "Pas de chaîne vide");

setInputFilter(document.getElementById("sPrenom"), function(value) {
  return /^([^0-9]*)$/i.test(value); }, "Doit utiliser des caractères latins");

setInputFilter(document.getElementById("sPrenom"), function(value) {
  return /^(?!\s*$).{1,}$/.test(value); }, "Pas de chaîne vide");

setInputFilter(document.getElementById("sCodePostal"), function(value) {
  return /^\d*$/.test(value); }, "Seulement des chiffres");

setInputFilter(document.getElementById("sCodePostal"), function(value) {
  return /^(?!\s*$).{5,5}$/.test(value); }, "5 caractères exactement");

setInputFilter(document.getElementById("sVille"), function(value) {
  return /^([^0-9]*)$/i.test(value); }, "Doit utiliser des caractères latins");
 
setInputFilter(document.getElementById("sTelephone"), function(value) {
  return /^[^a-zA-Z]*$/i.test(value); }, "Doit utiliser des caractères hexadécimaux");

setInputFilter(document.getElementById("sTelephone"), function(value) {
  return /^(?!\s*$).{10,20}$/.test(value); }, "Minimum 10 caractères, maximum 20 caractères");

const formulaire = document.getElementById("formulaire");
const btnsubmit = document.getElementById("btnsubmit");

formulaire.addEventListener("change", () => {
  const champs = document.querySelectorAll(".champ");
  const valeurs = new Set();

  const champsRemplis = Array.from(champs).every((champ) => champ.value);

  Array.from(champs)
    .filter((champ) => champ.tagName === "SELECT")
    .forEach((select) => {
      valeurs.add(select.value);
    });
  const selectDifferents = valeurs.size === 10;

  if (champsRemplis && selectDifferents) {
    btnsubmit.style.backgroundColor = "green";
    btnsubmit.disabled= false;
  } else {
    btnsubmit.style.backgroundColor = "grey";
    btnsubmit.disabled= true;
  }
});

setBouton();

