function togglePassword(id,button){
    var input=document.getElementById(id);
    if(!input)return;
    input.type=input.type==='password'?'text':'password';
    button.textContent=input.type==='password'?'Tampilkan':'Sembunyikan';
}
function updateQuotaHint(select){
    var option=select.options[select.selectedIndex],hint=document.getElementById('quota-hint');
    if(!hint||!option||!option.value){if(hint)hint.textContent='';return;}
    var remaining=Math.max(0,Number(option.dataset.kuota)-Number(option.dataset.daftar));
    hint.textContent='Kuota tersedia: '+remaining;
}
function updateTextCount(input,id,max){
    var el=document.getElementById(id);
    if(el)el.textContent=input.value.length+' / '+max;
}
document.addEventListener('DOMContentLoaded',function(){
    var major=document.getElementById('jurusan');
    if(major)updateQuotaHint(major);
    document.querySelectorAll('form[onsubmit]').forEach(function(form){form.addEventListener('submit',function(){form.classList.add('was-validated');});});
});
