package com.example.formwidgets;

import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import androidx.appcompat.app.AppCompatActivity;

public class ExerciseActivity extends AppCompatActivity {
    // Khai báo các biến ứng với các View
    EditText edtInput;
    Button btnShow;
    TextView tvResult;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        if (getSupportActionBar() != null) {
            getSupportActionBar().hide();
        }
        setContentView(R.layout.activity_exercise);

        // Ánh xạ View
        edtInput = findViewById(R.id.edtInput);
        btnShow = findViewById(R.id.btnShow);
        tvResult = findViewById(R.id.tvResult);

        // Xử lý sự kiện bấm nút
        btnShow.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                String noiDung = edtInput.getText().toString().trim();
                if (noiDung.isEmpty()) {
                    edtInput.setError("Hãy nhập nội dung");
                    return;
                }
                tvResult.setText(noiDung);
            }
        });
    }
}