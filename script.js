const expField = document.getElementById('exp');
const resField = document.getElementById('res');

const history = document.getElementById('hist');
const operators = ['+', '-', '*', '/'];

function append(value) {
    const current = expField.value;
    const lastChar = current[current.length - 1];

    if (operators.includes(value) && operators.includes(lastChar)) {
      expField.value = current.slice(0, -1) + value;
      return;
    }

    expField.value += value;

}
function clearAll() {
    expField.value = '';
    resField.value = '';
}

function backspace() {
    expField.value = expField.value.slice(0, -1);
}
    
    
function calculate() {
    if (!expField.value) return;

    try {
      const answer = eval(expField.value);

      if (!isFinite(answer)) {
        resField.value = 'Error (div by 0)';
      } else {
        resField.value = answer;
      }
    } catch (err) {
      resField.value = 'Syntax Error';
    }
    history.value += expField.value+ "=" + resField.value + "\n";
}