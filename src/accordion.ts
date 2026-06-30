/**
 * .accordion-item の開閉。
 * .accordion-header のクリックで親 .accordion-item に .open をトグル。
 */
export function initAccordion(): void {
  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;
    const header = target.closest<HTMLElement>('.accordion-header');
    if (!header) return;
    const item = header.parentElement;
    if (!item || !item.classList.contains('accordion-item')) return;
    item.classList.toggle('open');
  });
}
