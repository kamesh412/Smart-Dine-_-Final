// CATEGORY CLICK FILTER
document.querySelectorAll('.icon-cat').forEach(cat=>{
    cat.addEventListener('click',()=>{
        let c = cat.dataset.cat;

document.querySelectorAll('.icon-cat')
        .forEach(x=>x.classList.remove('active'));
        cat.classList.add('active');

        document.querySelectorAll('.item').forEach(item=>{
            item.style.display =
                item.dataset.cat===c ? 'flex' : 'none';
        });
    });
});

// SEARCH FILTER
document.getElementById('searchInput').addEventListener('keyup',function(){
    let v = this.value.toLowerCase();
    document.querySelectorAll('.item').forEach(i=>{
        i.style.display =
            i.querySelector('.name').innerText.toLowerCase().includes(v)
            ? 'flex' : 'none';
    });
});
