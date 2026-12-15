import { chromium } from '/opt/node22/lib/node_modules/playwright/index.mjs';
const b = await chromium.launch();
let bad = 0;
const say = ( ok, m ) => { if ( ! ok ) bad++; console.log( `  ${ok ? 'ok  ' : 'FAIL'} ${m}` ); };

const PAGES = [
  [ 'next-index.html', 'فهرست' ],
  [ 'next-author.html', 'نویسنده' ],
  [ 'next-single.html', 'مطلب' ],
  [ 'next-front.html', 'صفحه اصلی' ],
  [ 'next-topic.html', 'موضوع' ],
];

for ( const [ file, pageName ] of PAGES )
for ( const w of [ 320, 390, 768, 1440 ] ) {
  const p = await b.newPage( { viewport: { width: w, height: 900 } } );
  const errs = []; p.on( 'pageerror', e => errs.push( String( e ) ) );
  await p.goto( 'file:///home/user/pandora/techrato-next/tests/' + file );
  await p.waitForTimeout( 250 );
  const r = await p.evaluate( () => {
    const small = [];
    document.querySelectorAll( 'body *' ).forEach( el => {
      if ( ! el.offsetParent && el.tagName !== 'BODY' ) return;
      const hasText = [ ...el.childNodes ].some( n => n.nodeType === 3 && n.textContent.trim() );
      if ( ! hasText ) return;
      const fs = parseFloat( getComputedStyle( el ).fontSize );
      if ( fs < 12 ) small.push( el.tagName.toLowerCase() + '.' + String( el.className ).split( /\s+/ )[0] + '=' + fs );
    } );
    const cw = document.documentElement.clientWidth;
    const out = [ ...document.querySelectorAll( 'body *' ) ]
      .filter( el => { const x = el.getBoundingClientRect(); return x.width > 0 && ( x.right > cw + 1 || x.left < -1 ); } )
      .map( el => el.tagName.toLowerCase() + '.' + String( el.className ).split( /\s+/ )[0] );
    return {
      scroll: document.documentElement.scrollWidth, client: cw,
      small: [ ...new Set( small ) ].slice( 0, 6 ),
      out: [ ...new Set( out ) ].slice( 0, 6 ),
    };
  } );
  console.log( `--- ${pageName} @ ${w}px` );
  say( r.scroll <= r.client, `بدون اسکرول افقی (${r.scroll}/${r.client})` );
  say( r.small.length === 0, r.small.length ? 'متن زیر ۱۲px: ' + r.small.join( ', ' ) : 'هیچ متنی زیر ۱۲px نیست' );
  say( r.out.length === 0, r.out.length ? 'بیرون‌زدگی: ' + r.out.join( ', ' ) : 'هیچ عنصری بیرون نزده' );
  say( ! errs.length, errs.length ? 'خطا: ' + errs[0] : 'بدون خطای جاوااسکریپت' );
  await p.close();
}

// The brand typeface really arrives, and nothing silently 404s.
{
  const p = await b.newPage( { viewport: { width: 1440, height: 900 } } );
  const lost = [];
  p.on( 'requestfailed', r => lost.push( r.url().split( '/' ).pop() + ' :: ' + r.failure().errorText ) );
  await p.goto( 'file:///home/user/pandora/techrato-next/tests/next-front.html' );
  await p.evaluate( () => document.fonts.ready );
  console.log( '--- فونت' );
  const f = await p.evaluate( () => ( {
    // Each weight the design asks for must come from the variable file.
    ok: [ 400, 500, 700, 800 ].every( w => document.fonts.check( w + ' 16px Vazirmatn' ) ),
    status: [ ...document.fonts ].map( x => x.family + ':' + x.status ).join( ', ' ),
    stack: getComputedStyle( document.body ).fontFamily,
  } ) );
  say( f.ok, `وزیرمتن در هر چهار وزن بارگذاری شد (${f.status})` );
  say( /^Vazirmatn/.test( f.stack ), 'اولین فونت در صف، وزیرمتن است' );
  say( ! lost.length, lost.length ? 'فایل بارگذاری نشد: ' + lost.join( ' | ' ) : 'هیچ فایلی گم نشده' );
  await p.close();
}

// Landmarks, skip link and focus — the keyboard gate.
{
  const p = await b.newPage( { viewport: { width: 1440, height: 900 } } );
  await p.goto( 'file:///home/user/pandora/techrato-next/tests/next-index.html' );
  await p.waitForTimeout( 200 );
  console.log( '--- دسترس‌پذیری' );
  const marks = await p.evaluate( () => ( {
    banner: !! document.querySelector( 'header[role="banner"]' ),
    main: !! document.querySelector( 'main#tk-main[role="main"]' ),
    info: !! document.querySelector( 'footer[role="contentinfo"]' ),
    h1: document.querySelectorAll( 'h1' ).length,
    searchLabel: !! document.querySelector( '.tk-search label[for]' ),
    dir: document.documentElement.getAttribute( 'dir' ),
    lang: document.documentElement.getAttribute( 'lang' ),
  } ) );
  say( marks.banner && marks.main && marks.info, 'landmarkهای banner/main/contentinfo' );
  say( marks.h1 === 1, `دقیقاً یک h1 (${marks.h1})` );
  say( marks.searchLabel, 'فیلد جست‌وجو label دارد' );
  say( marks.dir === 'rtl' && /^fa/.test( marks.lang || '' ), `dir=${marks.dir} lang=${marks.lang}` );

  await p.keyboard.press( 'Tab' );
  const skip = await p.evaluate( () => {
    const a = document.activeElement;
    const r = a.getBoundingClientRect();
    return { cls: a.className, visible: r.left > -100, outline: getComputedStyle( a ).outlineWidth };
  } );
  say( /tk-skip/.test( skip.cls ) && skip.visible, 'اولین Tab روی «پرش به محتوا» و دیده می‌شود' );
  await p.close();
}

console.log( bad ? `\n${bad} مشکل` : '\nهمه‌ی گیت‌ها پاس شد' );
await b.close();
process.exit( bad ? 1 : 0 );
