var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  // fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  // if (valid) {
  //   document.getElementsByClassName("step")[currentTab].className += " finish";
  // }
  return valid; // return the valid status
}

// function fixStepIndicator(n) {
//   // This function removes the "active" class of all steps...
//   var i, x = document.getElementsByClassName("step");
//   for (i = 0; i < x.length; i++) {
//     x[i].className = x[i].className.replace(" active", "");
//   }
//   //... and adds the "active" class on the current step:
//   x[n].className += " active";
// }
function AddHtmlElement()
	{
		var divElement = document.getElementById('MYDIV'); 
		var divNumber= document.getElementById('hiddenValue'); 
		var num = (document.getElementById('hiddenValue').value -1)+ 2; 
		divNumber.value = num; 
		var newdiv = document.createElement('div'); 
		var divClass = 'tab form'+divNumber.value;
		var divId = 'form'+divNumber.value
		newdiv.setAttribute('class',divClass);
		var divLoadedText='Div '+num+' Is Added!';	
		divElement.appendChild(newdiv);
		newdiv.innerHTML = 
    `    <div class="fields">
    <div class="input-field">
      <label>NIK</label>
      <input id="nik" name="nik[`+(divNumber.value)+`]" type="number" placeholder="Masukkan NIK anda" required>
    </div>
    <div class="input-field">
      <label>Nama Lengkap</label>
      <input id="nama" name="nama[`+(divNumber.value)+`]" type="text" placeholder="Masukkan nama lengkap anda" required>
    </div>

    <div class="input-field">
      <label>Jenis Kelamin</label>
      <select id="jk" name="jk[`+(divNumber.value)+`]" required="">
                        <option selected="">Pilih jenis kelamin</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="laki-laki">Perempuan</option>
                    </select>            </div>

    <div class="input-field">
      <label>Tempat Lahir</label>
      <input id="tmpt_lahir" name="tmpt_lahir[`+(divNumber.value)+`]" type="text" placeholder="Masukkan tempat lahir anda" required>
    </div>

    <div class="input-field">
      <label>Tanggal Lahir</label>
      <input id="tgl_lahir" name="tgl_lahir[`+(divNumber.value)+`]" type="date" required>
    </div>

    <div class="input-field">
      <label>Agama</label>
      <input id="agama" name="agama[`+(divNumber.value)+`]" type="text" placeholder="Masukkan agama anda" required>
    </div>
    <div class="input-field">
      <label>Pendidikan</label>
      <input id="pendidikan" name="pendidikan[`+(divNumber.value)+`]" type="text" placeholder="Masukkan pendidikan anda" required>
    </div>
    <div class="input-field">
      <label>Jenis Pekerjaan</label>
      <input id="pekerjaan" name="pekerjaan[`+(divNumber.value)+`]" type="text" placeholder="Masukkan jenis pekerjaan anda" required>
    </div>
    <div class="input-field">
      <label>Status Perkawinan</label>
      <input id="sts_kawin" name="sts_kawin[`+(divNumber.value)+`]" type="text" placeholder="Masukkan status perkawinan anda" required>
    </div>
    <div class="input-field">
      <label>Status Hubungan</label>
      <input id="sts_hub" name="sts_hub[`+(divNumber.value)+`]" type="text" placeholder="Masukkan status hubungan anda" required>
    </div>
    <div class="input-field">
      <label>Kewarganegaraan</label>
      <input id="kewarganegaraan" name="kewarganegaraan[`+(divNumber.value)+`]" type="text" placeholder="Masukkan kewarganegaraan anda" required>
    </div>
    <div class="input-field">
      <label>Nama Ayah</label>
      <input id="nama_ayah" name="nama_ayah[`+(divNumber.value)+`]" type="text" placeholder="Masukkan nama ayah anda" required>
    </div>
    <div class="input-field">
      <label>Nama Ibu</label>
      <input id="nama_ibu" name="nama_ibu[`+(divNumber.value)+`]" type="text" placeholder="Masukkan nama ibu anda" required>
    </div>
  </div>
    `
        ;  
	}
	function RemoveHtmlElement()
	{  
		var num1 = document.getElementById('hiddenValue').value; 
		var divNumber= document.getElementById('hiddenValue'); 
		if (num1 <= 1){
      alert('Anggota Keluarga tidak boleh kurang dari 1')
     
    }
    else {
      var num = (document.getElementById('hiddenValue').value -1); 
      // divNumber.value = num; 
      var element = document.getElementsByClassName("form"+num1);
      divNumber.value = num; 
    }
		console.log(element);
		// element.parentNode.removeChild(element);
		const text = document.querySelectorAll(".form"+num1)
for (const el of text) {
  el.parentNode.removeChild(el);
}
	}
	