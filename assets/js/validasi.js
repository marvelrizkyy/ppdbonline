function validateRegistration(form){
    var nisn=form.querySelector('[name="nisn"]');
    if(nisn && !/^\d{10}$/.test(nisn.value)){nisn.setCustomValidity('NISN harus tepat 10 digit.');nisn.reportValidity();nisn.setCustomValidity('');return false;}
    var phone=form.querySelector('[name="no_hp"]');
    if(phone && (phone.value.length<8 || phone.value.length>20)){phone.setCustomValidity('Nomor HP harus 8 sampai 20 karakter.');phone.reportValidity();phone.setCustomValidity('');return false;}
    return true;
}
function validateAnnouncement(form){
    var title=form.querySelector('[name="judul"]');
    return !!title && title.value.trim().length>0 && title.value.length<=180 && form.querySelector('[name="isi"]').value.trim().length>0;
}
