// script.js 内
document.addEventListener("DOMContentLoaded", () => {
  // const qrContainer = document.getElementById("qrcode");
  // if(qrContainer){ // QRコード用の要素がある場合のみ生成
  //   const userId = 3;
  //   const url = `https://example.com/enter.php?uid=${userId}`;
  //   new QRCode(qrContainer, { text: url, width: 200, height: 200 });
  // }

  // ハンバーガー処理
  const hamburger = document.querySelector(".hamburger");
  const spMenu = document.querySelector(".sp-menu");
  if(hamburger && spMenu){
    hamburger.addEventListener("click", () => {
      spMenu.classList.toggle("active");
      hamburger.classList.toggle("active");
    });
  };

  const list = document.querySelectorAll(".sp-li");
  list.forEach((li) => {
    li.addEventListener("click",()=>{
      spMenu.classList.toggle("active");
      hamburger.classList.toggle("active");
    })
  });
});
