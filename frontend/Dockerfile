FROM nginx:alpine

# Copy ไฟล์หน้าเว็บเข้าไปใน Server
COPY ./src /usr/share/nginx/html

# Copy ไฟล์ Config Nginx (ถ้าต้องการปรับแต่ง Route ในอนาคต)
# COPY nginx.conf /etc/nginx/conf.d/default.conf

EXPOSE 80