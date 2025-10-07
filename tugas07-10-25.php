public class Produk {
    public static void main(String[] args) {
        // Deklarasi variabel
        String nama_produk = "Buku PHP untuk Pemula";
        double harga_produk = 120000;
        double diskon = 0.1; // 10%

        // Hitung harga setelah diskon
        double harga_setelah_diskon = harga_produk - (harga_produk * diskon);

        // Tampilkan data dalam format HTML
        System.out.println("<html>");
        System.out.println("<head><title>Info Produk</title></head>");
        System.out.println("<body>");
        System.out.println("<h2>" + nama_produk + "</h2>");
        System.out.println("<p>Harga: Rp " + harga_produk + "</p>");
        System.out.println("<p>Diskon: " + (diskon * 100) + "%</p>");
        System.out.println("<p>Harga Setelah Diskon: Rp " + harga_setelah_diskon + "</p>");
        System.out.println("</body>");
        System.out.println("</html>");
    }
}
