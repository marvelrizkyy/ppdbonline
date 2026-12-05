function liveFilterRows(){
    var input=document.getElementById('q'),table=document.getElementById('registrants-table');
    if(!input||!table)return;
    var needle=input.value.toLocaleLowerCase();
    table.querySelectorAll('tbody tr').forEach(function(row){row.hidden=row.textContent.toLocaleLowerCase().indexOf(needle)===-1;});
}
document.addEventListener('DOMContentLoaded',function(){
    var canvas=document.getElementById('registrationChart'),data=window.ppdbChartData;
    if(!canvas||!data||!canvas.getContext)return;
    var ctx=canvas.getContext('2d'),dpr=window.devicePixelRatio||1,width=canvas.clientWidth,height=canvas.clientHeight;
    canvas.width=width*dpr;canvas.height=height*dpr;ctx.scale(dpr,dpr);
    var max=Math.max(1,Math.max.apply(null,data.values)),barWidth=Math.min(100,width/4),gap=width/6;
    ctx.font='14px sans-serif';ctx.textAlign='center';
    data.values.forEach(function(value,index){
        var x=gap+(barWidth+gap)*index,barHeight=(height-48)*value/max;
        ctx.fillStyle=index===0?'#145da0':'#36a2eb';ctx.fillRect(x,height-28-barHeight,barWidth,barHeight);
        ctx.fillStyle='#172b4d';ctx.fillText(String(value),x+barWidth/2,height-34-barHeight);
        ctx.fillText(data.labels[index],x+barWidth/2,height-8);
    });
});
