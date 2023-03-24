// Restricts input for the given textbox to the given inputFilter.
function setInputFilter(textbox, inputFilter, errMsg) {
    ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop", "focusout"].forEach(function(event) {
      textbox.addEventListener(event, function(e) {
        if (inputFilter(this.value)) {
          // Accepted value
          if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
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
  
  // Install input filters.
  setInputFilter(document.getElementById("SNom"), function(value) {
    return /^([^0-9]*)$/i.test(value); }, "Must use alphabetic latin characters");
  setInputFilter(document.getElementById("SNom"), function(value) {
    return /^(?!\s*$).{1,20}$/.test(value); }, "Maximum 20 characters allowed, empty string not allowed");
  setInputFilter(document.getElementById("SPrenom"), function(value) {
    return /^([^0-9]*)$/i.test(value); }, "Must use alphabetic latin characters");
  setInputFilter(document.getElementById("SPrenom"), function(value) {
    return /^(?!\s*$).{1,20}$/.test(value); }, "Maximum 20 characters allowed, empty string not allowed");
  setInputFilter(document.getElementById("sAdresse"), function(value) {
    return /^(?!\s*$).{1,35}$/.test(value); }, "Maximum 35 characters allowed, empty string not allowed");
  setInputFilter(document.getElementById("sCodePostal"), function(value) {
    return /^\d*$/.test(value); }, "Must be an unsigned integer");
  setInputFilter(document.getElementById("sCodePostal"), function(value) {
    return /^(?!\s*$).{1,20}$/.test(value); }, "Maximum 20 characters allowed, empty string not allowed");
  setInputFilter(document.getElementById("sVille"), function(value) {
    return /^([^0-9]*)$/i.test(value); }, "Must use alphabetic latin characters");
  setInputFilter(document.getElementById("sVille"), function(value) {
    return /^(?!\s*$).{1,20}$/.test(value); }, "Maximum 20 characters allowed, empty string not allowed");
  setInputFilter(document.getElementById("sTelephone"), function(value) {
    return /^[^a-zA-Z]*$/i.test(value); }, "Must use hexadecimal characters");
  setInputFilter(document.getElementById("sTelephone"), function(value) {
    return /^(?!\s*$).{10,20}$/.test(value); }, "Maximum 20 characters allowed, empty string not allowed");