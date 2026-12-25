package com.example.formwidgets;

import android.os.Bundle;
import android.widget.EditText;
import androidx.appcompat.app.AppCompatActivity;

public class EdittextActivity extends AppCompatActivity {
    EditText edtUsername, edtPassword;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_edittext);

        edtUsername = findViewById(R.id.edtUsername);
        edtPassword = findViewById(R.id.edtPassword);
        // Đặt sẵn nội dung gợi ý cho ô Username (có thể xóa dòng này)
        edtUsername.setText("");
        edtUsername.requestFocus();
    }
}