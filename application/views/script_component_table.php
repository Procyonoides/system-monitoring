<script>
    function renderTableBody(target_element, data, numbering) {
        if (target_element) {
            target_element.innerHTML="";

            data.forEach((row, index) => {
                const tr=document.createElement('tr');
                
                if (numbering) {
                    const td_numbering=document.createElement('td');
                    td_numbering.textContent=index+1;
                    tr.appendChild(td_numbering);
                }

                Object.entries(row).forEach(([key, value]) => {
                    const td=document.createElement('td');
                    
                    if (typeof value === 'string' && value.includes('<span')) {
                        td.innerHTML=value;
                    }
                    else if (key === 'action') {
                        td.innerHTML=value;
                    } else {
                        td.textContent=value ?? '';
                    }


                    tr.appendChild(td);
                });

                target_element.appendChild(tr);
            });
        } else {
            console.warn('renderTableBody: Target elememnt missing.');
        }
    }

    function renderTableInformation(target_element, data_information) {
        if (target_element) {
            const target_element_start_information=target_element.querySelector('#start');
            const target_element_end_information=target_element.querySelector('#end');
            const target_element_total_information=target_element.querySelector('#total');
            const target_element_total_search_information=target_element.querySelector('#total_search');
            const target_element_search_information=target_element.querySelector('#search_information');

            if (data_information && typeof data_information === 'object') {
                if (target_element_start_information) target_element_start_information.textContent=data_information.start ?? 0;
                if (target_element_end_information) target_element_end_information.textContent=data_information.end ?? 0;
                if (target_element_total_information) target_element_total_information.textContent=data_information.search ?? 0;
                if (target_element_total_search_information) target_element_total_search_information.textContent=data_information.total ?? 0;
                if (target_element_search_information) {
                    if (data_information.search && data_information.search > 0 && data_information.search !== data_information.total) {
                        target_element_search_information.style.display="inline";
                    } else {
                        target_element_search_information.style.display="none";
                    }
                }
            }
        } else {
            console.warn('renderTableInformation: Target element or data information are missing.');
        }
    }

    function renderTablePagination(target_element, data_information, data_page, render_function) {
        if (target_element && typeof render_function === 'function') {
            const target_element_pagination_number = target_element.querySelector('ul');

            if (target_element_pagination_number) {
                const list_item=target_element_pagination_number.querySelectorAll('li');
                const list_item_previous=list_item[0];
                const list_item_next=list_item[list_item.length - 1];

                list_item.forEach((li, index) => {
                    if (index !== 0 && index !== list_item.length - 1) li.remove();
                });

                const total_page=parseInt(data_information.total_page) || 1;
                const page=parseInt(data_page) || 1;

                if (page <= 1) {
                    list_item_previous.classList.add("disabled");
                } else {
                    list_item_previous.classList.remove("disabled");
                    list_item_previous.onclick=function(e) {
                        e.preventDefault();
                        render_function(page - 1);
                    };
                }

                if (page >= total_page) {
                    list_item_next.classList.add("disabled");
                } else {
                    list_item_next.classList.remove("disabled");
                    list_item_next.onclick = function(e) {
                        e.preventDefault();
                        render_function(page + 1);
                    };
                }

                if (total_page <= 5) {
                    for (let i = 1; i <= total_page; i++) {
                        createPageItem(i, page, target_element_pagination_number, list_item_next, render_function);
                    }
                } else {
                    if (page <= 3) {
                        const ellipsis=document.createElement('li');
                        for (let i = 1; i <= 4; i++) createPageItem(i, page, target_element_pagination_number, list_item_next, render_function);

                        ellipsis.className='page-item disabled';
                        ellipsis.innerHTML='<a class="page-link">...</a>';
                        target_element_pagination_number.insertBefore(ellipsis, list_item_next);

                        createPageItem(total_page, page, target_element_pagination_number, list_item_next, render_function);
                    } else if (page >= total_page - 2) {
                        const ellipsis=document.createElement('li');

                        createPageItem(1, page, target_element_pagination_number, list_item_next, render_function);

                        ellipsis.className='page-item disabled';
                        ellipsis.innerHTML='<a class="page-link">...</a>';
                        target_element_pagination_number.insertBefore(ellipsis, list_item_next);

                        for (let i = total_page - 3; i <= total_page; i++) createPageItem(i, page, target_element_pagination_number, list_item_next, render_function);
                    } else {
                        createPageItem(1, page, target_element_pagination_number, list_item_next, render_function);

                        const ellipsis1=document.createElement('li');
                        const ellipsis2=document.createElement('li');

                        ellipsis1.className='page-item disabled';
                        ellipsis1.innerHTML='<a class="page-link">...</a>';
                        target_element_pagination_number.insertBefore(ellipsis1, list_item_next);

                        createPageItem(page - 1, page, target_element_pagination_number, list_item_next, render_function);
                        createPageItem(page, page, target_element_pagination_number, list_item_next, render_function);
                        createPageItem(page + 1, page, target_element_pagination_number, list_item_next, render_function);

                        ellipsis2.className='page-item disabled';
                        ellipsis2.innerHTML='<a class="page-link">...</a>';
                        target_element_pagination_number.insertBefore(ellipsis2, list_item_next);

                        createPageItem(total_page, page, target_element_pagination_number, list_item_next, render_function);
                    }
                }
            }
        } else {
            console.warn('renderTablePagination: Target element or data information or render function missing');
        }
    }

    function actionFilter(target_element, render_function) {
        if (target_element && typeof render_function === 'function') {
            const sortable_column=target_element.querySelectorAll('th.sortable-column');

            sortable_column.forEach((th, index)=>{
                let icon=th.querySelector(".glyphicon");
                let direction="";
                let column=th.getAttribute('data-column');

                if (!icon) return;

                th.addEventListener('click', function () {
                    sortable_column.forEach((other_th) => {
                        if (other_th !== th) {
                            const other_icon=other_th.querySelector(".glyphicon");
                            if (other_icon) {
                                other_icon.classList.remove("glyphicon-sort-by-attributes", "glyphicon-sort-by-attributes-alt");
                                other_icon.classList.add("glyphicon-sort");
                                other_icon.style.opacity="0.2";
                            }
                            other_th.direction="";
                        }
                    });

                    if (direction === "" || direction === "asc") {
                        direction="desc";
                        icon.classList.remove("glyphicon-sort", "glyphicon-sort-by-attributes-alt");
                        icon.classList.add("glyphicon-sort-by-attributes");
                        icon.style.opacity="1";
                    } else {
                        direction="asc";
                        icon.classList.remove("glyphicon-sort", "glyphicon-sort-by-attributes");
                        icon.classList.add("glyphicon-sort-by-attributes-alt");
                        icon.style.opacity="1";
                    }

                    render_function(column, direction);
                }) 
            })
        } else {
            console.warn('actionFilter: Target element or render function missing.')
        }
    }

    function actionSelectLength(target_element, render_function) {
        if (target_element && typeof render_function === 'function') {

            target_element.addEventListener("change", function() {
                const selected_value=parseInt(this.value);
                render_function(selected_value);
            })            
        } else {
            console.warn('actionSelectLength: Target element or render function missing.');
        }
    }

    function actionSearch(target_element, render_function) {
        if (target_element && typeof render_function == 'function') {

            target_element.addEventListener('input', function() {
                const search_value=this.value.trim();
                render_function(search_value);
            })
        } else {
            console.warn('actionSearch: Target element or render function missing.');
        }
    }

    function actionButton(target_element, render_function) {
        if (target_element && typeof render_function == 'function') {

            target_element.addEventListener('click', function(e) {
                e.preventDefault();
                render_function();
            })
        } else {
            console.warn('actionButton: Target element or render function missing.');
        }
    }

    function createPageItem(i, current_page, parent_ul, insert_before, render_function) {
        const create_element_li=document.createElement('li');
        const create_element_a=document.createElement('a');

        create_element_li.className='page-item' + (i === current_page ? ' active' : '');
        create_element_a.className='page-link';
        create_element_a.textContent=i;

        if (i === current_page) {
            create_element_a.style.pointerEvents='none';
            create_element_a.style.cursor='default';
        } else {
            create_element_a.href='#';
            create_element_a.addEventListener('click', e => {
                e.preventDefault();
                render_function(i);
            })
        }

        create_element_li.appendChild(create_element_a);
        parent_ul.insertBefore(create_element_li, insert_before);
    }
</script>