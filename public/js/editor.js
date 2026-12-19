import {menuBar} from './menubar.js';

const menubar = document.getElementById('menubar');
const rules = [];
var currentPage = 1;

window.addEventListener('load', () => {
    menuBar.init(menubar);

    [...document.querySelectorAll('div[data-menu]')].forEach((el) => {
        el.setAttribute('contenteditable', true);
        el.addEventListener('focus', (e) => {
            const target = e.currentTarget;
            [...document.querySelectorAll('.selected')].forEach((sel) => {
                sel.classList.toggle('selected', false)
            })
            target.classList.add('selected', true);
            menuBar.config(target);
        });
        el.addEventListener('unselect', (e) => {
            const target = e.currentTarget;
            target.classList.toggle('selected', false);
        })
        el.addEventListener('click', (e) => {
            e.stopPropagation();
        })
    });
    [...document.querySelectorAll('img[data-menu]')].forEach((img) => {
        img.addEventListener('click', (e) => {
            e.stopPropagation();
            [...document.querySelectorAll('.selected')].forEach((sel) => {
                sel.classList.toggle('selected', false)
            });
            [...document.querySelectorAll('img[data-menu]')].forEach((i) => {
                i.classList.toggle('selected', true);
            })
            menuBar.config(e.currentTarget);
        });
        img.addEventListener('unselect', (e) => {
            const target = e.currentTarget;
            target.classList.toggle('selected', false);
        })
        img.addEventListener('error', (e) => {
            e.target.style = 'display: none';
        })
    });
    [...document.querySelectorAll('[cssvar="article-info"]')].forEach((el) => {
        mutObserver.observe(el, {
            characterData: true,
            childList: true,
            subtree: true,
        });
        const txtarea = document.createElement('textarea');
        document.getElementById('frm').appendChild(txtarea);
        txtarea.id = `_${el.id}`;
        txtarea.name = `${el.id}`;
    })
    document.querySelector('#prev').addEventListener('click', (e) => page('prev'));
    document.querySelector('#next').addEventListener('click', (e) => page('next'));
});

window.addEventListener('click', (e) => {
    document.getElementById('edit_dial').style.display = "none";
    const elem = document.querySelector('.selected');
    const ev = new CustomEvent("unselect");
    if (elem)
        elem.dispatchEvent(ev);
});

window.addEventListener('beforeprint', (e) => {
    currentPage = parseInt(document.querySelector('.current').id.at(-1));
    [...document.querySelectorAll('.dial')].forEach((e) => e.style = "display:none");
    [...document.querySelectorAll('.selected')].forEach((el) => el.classList.toggle('selected', false));
    [...document.querySelectorAll('.current')].forEach((el) => el.classList.toggle('current', false));
});

window.addEventListener('afterprint', (e) => {
    document.getElementById('buttons').style.display = "block";
    page(currentPage);
});

function page(n) {
    const bprev = document.querySelector('button#prev');
    const bnext = document.querySelector('button#next');
    const curr = document.querySelector('.current');
    var p;
    if (typeof n == 'string') {
        p = parseInt(curr.id.at(-1));
        p += (n == 'prev') ? -1 : 1;
    }
    else {
        p = n;
    }
    if (curr)
        curr.classList.remove('current');
    document.getElementById('page' + p).classList.toggle('current', true);
    if (p == 1)
        bprev.setAttribute('disabled', 'true');
    else
        bprev.removeAttribute('disabled');
    if (p == 4)
        bnext.setAttribute('disabled', 'true');
    else
        bnext.removeAttribute('disabled');
}

const mutObserver = new MutationObserver((mutationList, observer) => {
    for (const mutation of mutationList) {
        if (["characterData", "childList"].includes(mutation.type)) {
            console.log('target', mutation.target);
            const div = divParent(mutation.target);
            if (div) {
                const field = document.querySelector(`textarea#_${div.id}`);
                const dv = document.querySelector(`div#${div.id}`);
                const v = dv.innerHTML;
                console.log('value', v);
                field.value = v;
                console.log(field.value);
            }
        }
    }
});

function cancel() {
    if (window.confirm('Voulez-vous abandonner les modifications ?'))
        window.close();
}

function save() {

}

function divParent(el) {
    if (el === null) {
        console.log(el);
        return null;
    }
    if (el !== null && el.tagName == 'DIV')
        return el;
    else
        return divParent(el.parentElement);
}
