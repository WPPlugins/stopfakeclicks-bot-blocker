(function(){
var s=document.currentScript;if(!s)return;var k=s.getAttribute("data-sfc");if(!k)return;
var hm=0;function hu(e){if(hm||(e&&e.isTrusted===false))return;hm=1;try{window.sfc_human=1;(window.dataLayer=window.dataLayer||[]).push({event:"sfc_human"})}catch(x){}}
["mousemove","touchstart","pointerdown","scroll"].forEach(function(t){addEventListener(t,hu,{passive:true,capture:true})});
var E="https://api.stopfakeclicks.com/c",LS="sfc_v",st=null,v=null,n=navigator;
function send(o){o.k=k;o.pl="woocommerce";var b=JSON.stringify(o);try{if(n.sendBeacon&&n.sendBeacon(E,b))return}catch(e){}try{fetch(E,{method:"POST",body:b,keepalive:true,mode:"no-cors"})}catch(e){}}
function rid(){var a=new Uint8Array(12);crypto.getRandomValues(a);var h="";for(var i=0;i<a.length;i++)h+=("0"+a[i].toString(16)).slice(-2);return h}
try{st=(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics"))?null:window.localStorage;var sv=JSON.parse(st.getItem(LS)||"null");if(sv&&sv.t>Date.now()-2592e6)v=sv.v}catch(e){}
var q=new URLSearchParams(location.search),cid=q.get("gclid")||q.get("gbraid")||q.get("wbraid");
if(cid){v=rid();try{st&&st.setItem(LS,JSON.stringify({v:v,t:Date.now()}))}catch(e){}
var X={},xk=["kw","pl","nw"];for(var xi=0;xi<3;xi++){var xv=q.get("sfc_"+xk[xi]);if(xv)X[xk[xi]]=xv.slice(0,120)}
send({e:"land",v:v,cid:cid.slice(0,200),p:location.pathname.slice(0,200),r:document.referrer.slice(0,200),h:{wd:!!n.webdriver,nl:!(n.languages&&n.languages.length),zs:!(screen.width&&screen.height)},x:X})}
try{var pc=window.Shopify&&window.Shopify.customerPrivacy,na=(pc&&pc.analyticsProcessingAllowed&&!pc.analyticsProcessingAllowed())||(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics-anonymous"));
if(!na)fetch(E.slice(0,-2)+"/v?k="+encodeURIComponent(k)).then(function(r){return r.json()}).then(function(c){if(!c||!c.v)return;var rh="";try{rh=document.referrer?new URL(document.referrer).hostname:""}catch(e){}
send({e:"view",p:location.pathname.slice(0,200),r:rh.slice(0,100),u:(q.get("utm_source")||"").slice(0,60),m:(q.get("utm_medium")||"").slice(0,30),a:cid||q.get("msclkid")?1:0,wd:!!n.webdriver})}).catch(function(){})}catch(e){}
if(!v)return;
var t0=Date.now(),sc=0,pv=/\/products?\//.test(location.pathname)?1:0;
var B={vm:0,fi:-1,mv:0,tc:0,ck:0,sy:0},D=document,vs=D.visibilityState==="visible"?t0:0;
function seen(){if(vs){var x=Date.now();B.vm+=x-vs;vs=x}}
D.addEventListener("visibilitychange",function(){if(D.visibilityState==="visible")vs=Date.now();else{seen();vs=0}});
function inp(k,e){if(e&&e.isTrusted===false)return;if(B.fi<0)B.fi=Date.now()-t0;if(B[k]<500)B[k]++}
var o={passive:true,capture:true};
addEventListener("mousemove",function(e){inp("mv",e)},o);addEventListener("touchstart",function(e){inp("tc",e)},o);addEventListener("pointerdown",function(e){inp("ck",e)},o);
addEventListener("scroll",function(e){inp("sy",e);var d=D.documentElement;if(!sc&&(scrollY+innerHeight)/Math.max(1,d.scrollHeight)>0.35)sc=1},o);
var fp=null,fq=0;
function ok(){try{if(s.getAttribute("data-fp")==="off")return 0;if(typeof wp_has_consent==="function"&&!wp_has_consent("marketing"))return 0;var cp=window.Shopify&&Shopify.customerPrivacy;if(cp&&cp.marketingAllowed&&!cp.marketingAllowed())return 0}catch(e){return 0}return 1}
function mk(){if(fp||fq||!ok()||!window.crypto||!crypto.subtle||!window.TextEncoder)return;fq=1;try{
var p=[n.userAgent,n.language,(n.languages||[]).join(),screen.width+"x"+screen.height+"x"+screen.colorDepth,window.devicePixelRatio,new Date().getTimezoneOffset(),Intl.DateTimeFormat().resolvedOptions().timeZone,n.hardwareConcurrency,n.deviceMemory,n.maxTouchPoints,n.platform];
var c=D.createElement("canvas");c.width=220;c.height=30;var x=c.getContext("2d");if(x){x.textBaseline="top";x.font="14px Arial";x.fillStyle="#f60";x.fillRect(100,1,60,20);x.fillStyle="#069";x.fillText("stopfakeclicks <1.0> Wq",2,2);x.fillStyle="rgba(102,204,0,0.7)";x.fillText("stopfakeclicks <1.0> Wq",4,8);p.push(c.toDataURL())}
var g=D.createElement("canvas").getContext("webgl");if(g){var r=g.getExtension("WEBGL_debug_renderer_info");p.push(g.getParameter(g.VERSION),g.getParameter(g.SHADING_LANGUAGE_VERSION),g.getParameter(g.MAX_TEXTURE_SIZE),r?g.getParameter(r.UNMASKED_VENDOR_WEBGL)+"|"+g.getParameter(r.UNMASKED_RENDERER_WEBGL):"");var l=g.getExtension("WEBGL_lose_context");l&&l.loseContext()}
crypto.subtle.digest("SHA-256",new TextEncoder().encode(p.join("~"))).then(function(h){var a=new Uint8Array(h),o="";for(var i=0;i<8;i++)o+=("0"+a[i].toString(16)).slice(-2);fp=o},function(){})}catch(e){}}
window.requestIdleCallback?requestIdleCallback(mk,{timeout:3e3}):setTimeout(mk,1e3);
function eng(e){seen();if(!fp)mk();var o={e:e,v:v,s:Math.round((Date.now()-t0)/1e3),sc:sc,pv:pv,p:location.pathname.slice(0,200),b:{vm:Math.min(B.vm,36e5),fi:B.fi,mv:B.mv,tc:B.tc,ck:B.ck,sy:B.sy}};if(fp)o.f=fp;send(o)}
setTimeout(function(){eng("engage")},1e4);addEventListener("pagehide",function(){eng("leave")});
var carted=0;function cart(){if(carted)return;carted=1;send({e:"cart",v:v})}
var bought=0;function buy(){if(bought)return;bought=1;send({e:"purchase",v:v})}
var of=window.fetch;if(of){window.fetch=function(u){try{var url=typeof u==="string"?u:(u&&u.url)||"";if(/\/cart\/add/.test(url))cart()}catch(e){}return of.apply(this,arguments)}}
document.addEventListener("submit",function(ev){var f=ev.target;if(f&&f.action&&/\/cart\/add/.test(f.action))cart()},true);
document.addEventListener("click",function(ev){var t=ev.target&&ev.target.closest&&ev.target.closest('.add_to_cart_button,.single_add_to_cart_button,[name="add-to-cart"],[name="add"]');if(t)cart()},true);
if(window.jQuery)window.jQuery(document.body).on("added_to_cart",cart);
if(/\/(thank_you|thank-you|orders\/|checkout\/order-received)/.test(location.pathname))buy();
function dl(a){try{if(!a)return;var g=a[0]==="event",e=g?a[1]:a.event,p=(g?a[2]:a)||{};p=p.ecommerce||p;if(e==="add_to_cart")cart();else if(e==="purchase"||(e==="conversion"&&p.transaction_id))buy()}catch(x){}}
try{var L=window.dataLayer=window.dataLayer||[];for(var i=0;i<L.length;i++)dl(L[i]);var lp=L.push;L.push=function(){for(var j=0;j<arguments.length;j++)dl(arguments[j]);return lp.apply(L,arguments)}}catch(x){}
window.sfc={cart:cart,purchase:buy};
})();