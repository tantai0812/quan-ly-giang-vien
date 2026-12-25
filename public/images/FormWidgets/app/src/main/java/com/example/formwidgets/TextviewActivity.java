package com.example.formwidgets;

import android.os.Bundle;
import android.widget.TextView;
import android.widget.Toast;
import androidx.appcompat.app.AppCompatActivity;

public class TextviewActivity extends AppCompatActivity {
    TextView tvXinChao;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_textview);

        // Ánh xạ TextView từ XML sang Java
        tvXinChao = findViewById(R.id.tvXinChao);
        // Lấy nội dung TextView và hiển thị bằng Toast
        Toast.makeText(this, "Xin chào!", Toast.LENGTH_SHORT).show();
        // Có thể đổi nội dung bằng mã lệnh:
        // tvXinChao.setText("CHÀO MỪNG!");
    }
}