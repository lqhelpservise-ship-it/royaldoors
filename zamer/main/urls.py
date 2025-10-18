from django.urls import path
from . import views
from django.contrib.auth.views import LoginView, LogoutView
from django.contrib.auth import views as auth_views
from . import api

urlpatterns = [
    path('healthz/', views.healthz, name='healthz'),
    path('', views.index, name='index'),
    path('interior/', views.interior, name='interior'),
    path('money/', views.money, name='money'),
    path('report/', views.report, name='report'),
    path('login/', LoginView.as_view(template_name='main/login.html'), name='login'),
    path('logout/', LogoutView.as_view(next_page='/'), name='logout'),
    path('password_reset/', auth_views.PasswordResetView.as_view(template_name='main/password_reset_form.html'), name='password_reset'),
    path('password_reset/done/', auth_views.PasswordResetDoneView.as_view(template_name='main/password_reset_done.html'), name='password_reset_done'),
    path('reset/<uidb64>/<token>/', auth_views.PasswordResetConfirmView.as_view(template_name='main/password_reset_confirm.html'), name='password_reset_confirm'),
    path('reset/done/', auth_views.PasswordResetCompleteView.as_view(template_name='main/password_reset_complete.html'), name='password_reset_complete'),
    path('add/', views.add_measurement, name='add_measurement'),
    path('add_interior/', views.add_interior_measurement, name='add_interior_measurement'),
    path('interior_measurements/', views.interior_measurements, name='interior_measurements'),
    path('add_money_transfer/', views.add_money_transfer, name='add_money_transfer'),
    path('export_report_excel/', views.export_report_excel, name='export_report_excel'),
    path('order_docx/<int:pk>/', views.generate_order_docx, name='generate_order_docx'),
    path('interior_order_docx/<int:pk>/', views.generate_interior_order_docx, name='generate_interior_order_docx'),
    path('send_order_docx_email/', views.send_order_docx_email, name='send_order_docx_email'),
    path('send_interior_order_docx_email/', views.send_interior_order_docx_email, name='send_interior_order_docx_email'),
    path('photos/<int:pk>/', views.photos_view, name='photos_view'),
    path('photos_interior/<int:pk>/', views.photos_interior_view, name='photos_interior_view'),
    path('photo/delete/<int:photo_id>/', views.delete_photo_view, name='delete_photo_view'),
    path('photo_interior/delete/<int:photo_id>/', views.delete_interior_photo_view, name='delete_interior_photo_view'),
    path('edit/<int:pk>/', views.edit_measurement, name='edit_measurement'),
    path('delete/<int:pk>/', views.delete_measurement, name='delete_measurement'),
    path('edit_interior/<int:pk>/', views.edit_interior_measurement, name='edit_interior_measurement'),
    path('delete_interior/<int:pk>/', views.delete_interior_measurement, name='delete_interior_measurement'),
    path('api/door-info/', api.get_door_info, name='api_door_info'),
    path('api/hostcms-webhook/', api.hostcms_webhook, name='hostcms_webhook'),
    path('api/cache-stats/', api.cache_stats, name='cache_stats'),
] 