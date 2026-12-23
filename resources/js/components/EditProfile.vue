<template>
    <div class="profile-page">
        <h1>Редактировать профиль</h1>
        <form @submit.prevent="saveProfile" enctype="multipart/form-data" id="saveProfileForm">
            <div class="form-group photo">
                <label>Фото:</label>

                <div v-if="profile.photo" class="photo-block">
                    <img :src="`/storage/${profile.photo}`" />
                </div>

                <input type="file" name="photo" id="photo">
            </div>
            <div class="form-group">
                <label>Имя:</label>
                <input v-model="profile.name" type="text" required>
            </div>
            <div class="form-group">
                <label>E-mail:</label>
                <input v-model="profile.email" type="text" required>
            </div>
            <div class="form-group">
                <label>Телефон:</label>
                <input v-model="profile.phone" type="text" required>
            </div>
            <div class="form-group">
                <label>Дата рождения:</label>
                <input v-model="profile.date" type="date">
            </div>
            <div class="form-group">
                <label>О себе:</label>
                <textarea v-model="profile.about"></textarea>
            </div>

            <div class="form-group button-group">
                <button type="submit" class="button button-aqua save-btn">Сохранить</button>
                <router-link to="/profile" class="button button-gray cancel-btn">Отмена</router-link>
            </div>
            <div v-if="msg" class="msg">{{ msg.value }}</div>
        </form>
    </div>
</template>


<script>
    import { useUserStore } from '@/store/user'

    export default{
        data(){
            return{
                profile: {},
                msg: {}
            } 
        },
        async created(){
            const userStore = useUserStore()
            userStore.fetchUserProfile().then(response => {
                this.profile = response;
            }).catch(error => {
                console.log(error);
            }); 
        },
        methods: {
            async saveProfile(){
                
                const formData = new FormData(document.getElementById('saveProfileForm'))
                var photo = document.querySelector('#photo')
                var msgBlock = document.querySelector('.msg');
                
                formData.append('photo', photo.files[0])
                formData.append('name', this.profile.name)
                formData.append('email', this.profile.email)              
                formData.append('phone', this.profile.phone)              
                formData.append('date', this.profile.date)              
                formData.append('about', this.profile.about)              
                
                const userStore = useUserStore()   
                await userStore.updateProfile(formData).then(response => {
                    this.msg.value = response.message;
                    msgBlock.classList.add('complete');
                }).catch(error => {
                    this.msg.value = error;
                    msgBlock.classList.add('error');
                });              
            }
        }
    }
</script>

<style scoped>
    .profile-page{
        max-width: 500px;
        margin: 60px auto;
        padding: 30px;
        background: #FFF;
        border-radius: 10px;
        box-shadow: 0px 10px 10px -5px #CCC;
    }
</style>