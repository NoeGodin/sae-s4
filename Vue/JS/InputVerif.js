// Restricts input for the given textbox to the given inputFilter.
function setInputFilter(textbox, inputFilter, errMsg) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
      textbox.addEventListener(event, function(e) {
        if (inputFilter(this.value)) {
          // Accepted value
          if (["keydown","mousedown"].indexOf(e.type) >= 0) {
            this.classList.remove("input-error");
            this.setCustomValidity("");
          }
          this.oldValue = this.value;
          this.oldSelectionStart = this.selectionStart;
          this.oldSelectionEnd = this.selectionEnd;
        } else if (this.hasOwnProperty("oldValue")) {
          // Rejected value - restore the previous one
          this.classList.add("input-error");
          this.setCustomValidity(errMsg);
          this.reportValidity();
          this.value = this.oldValue;
          this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
        } else {
          // Rejected value - nothing to restore
          this.value = "";
        }
      });
    });
  }
// 
  
// Installe les filtres d'input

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