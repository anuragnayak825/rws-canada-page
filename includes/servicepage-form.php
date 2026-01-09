<form action="">

  <h2>Turn Your Digital Idea Into Reality</h2>


  <div class="input-div">
    <input type="text" placeholder="Enter Your Number">
  </div>
  <div class="input-div phone-div">
    <img src="./images/canada_6211324.svg" alt="" class="img">
    <input id="canadaPhone" type="text" placeholder="+1 (647) 555-1298">
  </div>
  <div class="input-div">
    <input type="email" placeholder="Enter Your Email">
  </div>
  <div class="input-div">
    <select name="" id="">
      <option value="">-- select service --</option>
    </select>
  </div>

  <div class="input-div">
    <Textarea placeholder="Enter Your message"></Textarea>
  </div>


  <button>Send</button>

</form>

<script>
const input = document.getElementById("canadaPhone");

input.addEventListener("input", (e) => {
  let value = e.target.value.replace(/\D/g, "");

  // limit to 11 digits
  if (value.length > 11) {
    value = value.slice(0, 11);
  }

  // force +1 country code
  if (!value.startsWith("1")) {
    value = "1" + value;
  }

  let formatted = "+1";

  if (value.length > 1) {
    formatted += " (" + value.substring(1, 4);
  }
  if (value.length >= 5) {
    formatted += ") " + value.substring(4, 7);
  }
  if (value.length >= 8) {
    formatted += "-" + value.substring(7, 11);
  }

  e.target.value = formatted;
});

// prevent non-number keys
input.addEventListener("keydown", (e) => {
  if (
    !/[0-9]/.test(e.key) &&
    !["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Tab"].includes(e.key)
  ) {
    e.preventDefault();
  }
});
</script>