/* Quiet login screen helper: focus the first empty credential field. */
(function () {
  'use strict';
  var input = document.getElementById('user_login');
  if (input && !input.value) {
    input.focus();
  }
})();
