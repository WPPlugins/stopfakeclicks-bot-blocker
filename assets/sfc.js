(function(){
var s=document.currentScript;if(!s)return;var k=s.getAttribute("data-sfc");if(!k)return;
var E="https://api.stopfakeclicks.com/c",LS="sfc_v",st=null,v=null,n=navigator;
function send(o){o.k=k;o.pl="woocommerce";var b=JSON.stringify(o);try{if(n.sendBeacon&&n.sendBeacon(E,b))return}catch(e){}try{fetch(E,{method:"POST",body:b,keepalive:true,mode:"no-cors"})}catch(e){}}
function rid(){var a=new Uint8Array(12);crypto.getRandomValues(a);var h="";for(var i=0;i<a.length;i++)h+=("0"+a[i].toString(16)).slice(-2);return h}
try{st=(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics"))?null:window.localStorage;var sv=JSON.parse(st.getItem(LS)||"null");if(sv&&sv.t>Date.now()-2592e6)v=sv.v}catch(e){}
var q=new URLSearchParams(location.search),cid=q.get("gclid")||q.get("gbraid")||q.get("wbraid");
if(cid){v=rid();try{st&&st.setItem(LS,JSON.stringify({v:v,t:Date.now()}))}catch(e){}
send({e:"land",v:v,cid:cid.slice(0,200),p:location.pathname.slice(0,200),r:document.referrer.slice(0,200),h:{wd:!!n.webdriver,nl:!(n.languages&&n.languages.length),zs:!(screen.width&&screen.height)}})}
if(!v)return;
var t0=Date.now(),sc=0,pv=/\/products?\//.test(location.pathname)?1:0;
addEventListener("scroll",function(){var d=document.documentElement;if(!sc&&(scrollY+innerHeight)/Math.max(1,d.scrollHeight)>0.35)sc=1},{passive:true});
function eng(e){send({e:e,v:v,s:Math.round((Date.now()-t0)/1e3),sc:sc,pv:pv,p:location.pathname.slice(0,200)})}
setTimeout(function(){eng("engage")},1e4);addEventListener("pagehide",function(){eng("leave")});
var carted=0;function cart(){if(carted)return;carted=1;send({e:"cart",v:v})}
function buy(){send({e:"purchase",v:v})}
var of=window.fetch;if(of){window.fetch=function(u){try{var url=typeof u==="string"?u:(u&&u.url)||"";if(/\/cart\/add/.test(url))cart()}catch(e){}return of.apply(this,arguments)}}
document.addEventListener("submit",function(ev){var f=ev.target;if(f&&f.action&&/\/cart\/add/.test(f.action))cart()},true);
document.addEventListener("click",function(ev){var t=ev.target&&ev.target.closest&&ev.target.closest('.add_to_cart_button,.single_add_to_cart_button,[name="add-to-cart"],[name="add"]');if(t)cart()},true);
if(window.jQuery)window.jQuery(document.body).on("added_to_cart",cart);
if(/\/(thank_you|thank-you|orders\/|checkout\/order-received)/.test(location.pathname))buy();
window.sfc={cart:cart,purchase:buy};
})();