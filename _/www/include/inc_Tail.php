<footer>
    <div class="container">
        <div class="info">
            <img src="../images/footer_logo.png" alt="로고">
            <p class="detail">
            ADDRESS 서울시 강남구 논현로 168길 24, 글로리아빌딩 4층<br>
            TEL 02-543-2351-2&ensp;&ensp; FAX 02-543-2181
            </p>
            <p>ⓒGLORIA OPERA ALL RIGHTS RESERVED.</p>
            <div class="corp">
                <!-- <img src="../images/corp_img01.png" alt="로고"> -->
                <img src="../images/corp_img02.png" alt="로고">
                <img src="../images/corp_img03.png" alt="로고">
            </div>
            <p>법인의 공익위반사항에 대하여는 국세청, 문화체육관광부로 제보하여 주시기 바랍니다.</p>
        </div>
        <div class="sitemap">
            <ul>
                <li><a href="greetings.html">글로리아오페라단</a>
                    <ul>
                        <li><a href="greetings.html">인사말</a></li>
                        <li><a href="introduction.html">오페라단 소개</a></li>
                        <li><a href="history.html">연혁 / 단장님 약력</a></li>
                        <li><a href="location.html">오시는 길</a></li>
                    </ul>
                </li>
                <li><a href="../gloria/bbs/board.php?bo_table=A">공연 갤러리</a>
                    <ul>
                        <li><a href="../gloria/bbs/board.php?bo_table=A">역대 공연 포스터</a></li>
                        <li><a href="../gloria/bbs/board.php?bo_table=B">공연 갤러리</a></li>
                        <li><a href="../gloria/bbs/board.php?bo_table=C">콩쿠르</a></li>
                    </ul>
                </li>
                <li><a href="../gloria/bbs/board.php?bo_table=D">자료실</a>
                    <ul>
                        <li><a href="../gloria/bbs/board.php?bo_table=D">보도자료 및 공연 평</a></li>
                    </ul>
                </li>
                <li><a href="../gloria/bbs/board.php?bo_table=E">커뮤니티</a>
                    <ul>
                        <li><a href="../gloria/bbs/board.php?bo_table=E">뉴스 / 공지사항</a></li>
                        <li><a href="../gloria/bbs/board.php?bo_table=F">Q&A</a></li>
                    </ul>
                </li>
                <li><a href="recruit.html">후원회원</a>
                    <ul>
                        <li><a href="recruit.html">모십니다</a></li>
                        <li><a href="sponsor.html">후원회원</a></li>
                        <li><a href="../gloria/bbs/board.php?bo_table=G">기부금 활용실적</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <button onclick="backToTop()" id="btn-back-to-top" title="위로 가기">Top</button>
</footer>

<script>
    var swiper1 = new Swiper('.slider1', {
    autoplay: true,
    
    pagination: {
            el: '.swiper-pagination',
            clickable: true
        },

    navigation: {
        nextEl: '.slider1 .swiper-button-next',
        prevEl: '.slider1 .swiper-button-prev',
        },
    loop: true,
    });



    document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.querySelector('.menu a'); // .menu의 자식 a 요소 선택
    const sidePanel = document.getElementById('side-panel');
    const closeButton = document.getElementById('close-btn');

    // Menu button 클릭 시 side-panel 보이기
    menuButton.addEventListener('click', function(event) {
        event.preventDefault(); // 기본 링크 클릭 동작 방지
        sidePanel.style.left = "0";
    });

    // Close button 클릭 시 side-panel 숨기기
    closeButton.addEventListener('click', function() {
        sidePanel.style.left = "-100%";
    });
});

    $(document).ready(function () {
    $(".side-panel > ul > li > a").on("click", function (e) {
        e.preventDefault();

        // 현재 클릭한 메뉴 활성화
        $(".side-panel > ul > li > a").removeClass("active");
        $(this).addClass("active");

        // 하위 메뉴 토글
        let submenu = $(this).next("ul");
        $(".side-panel > ul > li > ul").not(submenu).slideUp(400);
        submenu.stop(true, true).slideToggle(400);
    });
});




// window.addEventListener('scroll', () => {
//   if (
//     document.body.scrollTop > 600 ||
//     document.documentElement.scrollTop > 600
//   ) {
//     document.getElementById('btn-back-to-top').style.display = 'flex';
//   } else {
//     document.getElementById('btn-back-to-top').style.display = 'none';
//   }
// });

// function backToTop() {
//   const position =
//     document.documentElement.scrollTop || document.body.scrollTop;
//   if (position) {
//     window.requestAnimationFrame(() => {
//       window.scrollTo(0, position - position / 10);
//       backToTop();
//     });
//   }
// }
let isAutoScrolling = false;

    // 스크롤 시 버튼 표시
    window.addEventListener('scroll', () => {
      const scrollPosition =
        document.body.scrollTop || document.documentElement.scrollTop;

      const btn = document.getElementById('btn-back-to-top');
      if (!btn) return;

      if (scrollPosition > 600) {
        btn.style.display = 'flex';
      } else {
        btn.style.display = 'none';
      }
    });

    // 부드러운 자동 스크롤
    function backToTop() {
      isAutoScrolling = true;

      const scroll = () => {
        const position =
          document.documentElement.scrollTop || document.body.scrollTop;

        if (position > 0 && isAutoScrolling) {
          window.scrollTo(0, position - position / 10);
          window.requestAnimationFrame(scroll);
        } else {
          isAutoScrolling = false;
        }
      };

      scroll();
    }

    // 사용자 개입 시 중단
    window.addEventListener('wheel', () => {
      isAutoScrolling = false;
    });
    window.addEventListener('touchstart', () => {
      isAutoScrolling = false;
    });
</script>