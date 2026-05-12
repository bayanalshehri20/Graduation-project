document.addEventListener('DOMContentLoaded',()=>{document.querySelectorAll('.confirm').forEach(a=>a.addEventListener('click',e=>{if(!confirm('Are you sure?'))e.preventDefault()}));});
