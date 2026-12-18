
/* CSS Grid Layout Module
   The CSS Grid Layout Module offers a grid-based layout system,
   with rows and columns, making it easier to design web pages
   without having to use floats and positioning. */

<!DOCTYPE html>
<html>
  <head>
    <meta>
    <title></title>
  </head>

  <style>
  body {
    background-color: hsl(293, 11%, 29%);
  }
  @font-face {
      font-family: font123;
      src: url(DKCrayon.ttf);
  }
    p {
      font-family: font123;
      font-size: 43px;
      text-align: center;
      font-weight: bold;
    }

    .link123 a {
      font-family: font123;
      font-size: 70px;
      text-align: center;
      font-weight: bold;
      padding: 0px 70px;
      text-decoration: none;
    }
    .link123 a:hover, link123 a:active{
      color: yellow;
      background-color: black;
      border: 0px solid;
      border-radius: 30px;
    }

    .item1 { grid-area: header; }
    .item2 { grid-area: menu; }
    .item3 { grid-area: main; }
    .item4 { grid-area: right; }
    .item5 { grid-area: footer;}

    .grid-container {
      display: grid;
      grid-template-areas:
      'header header header'
      'menu main right'
      'menu footer footer';
      grid-gap: 10px;
      background-color: rgba(158, 179, 222, 1);
      padding: 10px;
      margin: 35px 35px;
      border-radius: 30px;
    }

    .grid-container > div {
      background-image: linear-gradient(to top, #d299c2 0%, #fef9d7 100%);
      text-align: center;
      padding: 10px 0;
      font-size: 30px;
      border-radius: 35px;
    }
  </style>

  <body>

    <div class="grid-container">
      <div class="item1"><p>Mohon Maaf, Halaman Yang Anda Tuju <br/> Sedang Dalam Perbaikan</p></div>
      <div class="item2"><p> <br/> Repair <br/> Designe</p></div>
      <div class="item3"><p>Maintenance <br/> Databases</p></div>
      <div class="item4"><p>Upgrade <br/> Source Code</p></div>
      <div class="item5 link123"> <a href="/monitorix/menu_utama.php" title="Ke Halaman Utama">KEMBALI</a></div>
    </div>


  </body>
</html>
