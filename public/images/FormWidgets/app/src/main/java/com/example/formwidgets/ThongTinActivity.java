package com.example.formwidgets;

import android.os.Bundle;
import android.util.Patterns;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import androidx.appcompat.app.AppCompatActivity;

public class ThongTinActivity extends AppCompatActivity {
    EditText edtHoTen, edtNgaySinh, edtDienThoai, edtEmail;
    Button btnHienThi;
    TextView tvKetQua;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        if (getSupportActionBar() != null) {
            getSupportActionBar().hide();
        }
        setContentView(R.layout.activity_thong_tin);

        edtHoTen = findViewById(R.id.edtHoTen);
        edtNgaySinh = findViewById(R.id.edtNgaySinh);
        edtDienThoai = findViewById(R.id.edtDienThoai);
        edtEmail = findViewById(R.id.edtEmail);
        btnHienThi = findViewById(R.id.btnHienThi);
        tvKetQua = findViewById(R.id.tvKetQua);

        btnHienThi.setOnClickListener(v -> {
            String hoTen = edtHoTen.getText().toString().trim();
            String ngaySinh = edtNgaySinh.getText().toString().trim();
            String dienThoai = edtDienThoai.getText().toString().trim();
            String email = edtEmail.getText().toString().trim();

            // Kiểm tra dữ liệu nhập
            if (hoTen.isEmpty()) { edtHoTen.setError("Chưa nhập họ tên"); return; }
            if (dienThoai.length() != 10) { edtDienThoai.setError("Số điện thoại gồm 10 chữ số"); return; }
            if (!Patterns.EMAIL_ADDRESS.matcher(email).matches()) { edtEmail.setError("Email không hợp lệ"); return; }

            tvKetQua.setText("Họ tên: " + hoTen
                    + "\nNgày sinh: " + ngaySinh
                    + "\nĐiện thoại: " + dienThoai
                    + "\nEmail: " + email);
        });
    }
}