<template>
    <div class="profile-page">
        <h1>Профиль пользователя</h1>

        <div class="profile-detail">
            <div class="profile-photo">
                <img v-if="profile.photo" :src="`/storage/${profile?.photo}`" />
                <router-link :to="`/profile/${profile?.id}/edit`" class="button button-aqua">Изменить профиль</router-link>
                
                <div class="button button-brown" @click="logout()">Выйти</div>
            </div>
            <div class="profile-data">
                <div class="profile-item username">
                    <label>Имя:</label>
                    <span>{{ profile?.name }}</span>
                </div>
                <div class="profile-item useremail">
                    <label>E-mail:</label>
                    {{ profile?.email }}
                </div>
                <div v-if="profile.phone" class="profile-item userphone">
                    <label>Телефон:</label>
                    {{ profile?.phone }}
                </div>
                <div v-if="profile.date" class="profile-item userdate">
                    <label>Дата рождения:</label>
                    {{ profile?.date }}
                </div>
                <div v-if="profile.about" class="profile-item userabout">
                    <label>О себе:</label>
                    {{ profile?.about }}
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { useUserStore } from '@/store/user'
    import { useRouter } from 'vue-router';

    export default{
        setup() {
            const router = useRouter();
            return { router };
        },        
        data(){
            return{
                profile: {}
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
            logout(){
                const userStore = useUserStore()
                userStore.logout().then(response => {
                    this.router.push({ name: 'Login' })
                }).catch(error => {
                    console.log(error);
                });            
            }
        }        
    }
</script>

<style scoped>
    .profile-page{
        max-width: 700px;
        margin: 60px auto;
        padding: 30px;
        background: #FFF;
        border-radius: 10px;
        box-shadow: 0px 10px 10px -5px #CCC;
    }
    .profile-page .profile-detail{
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .profile-page .profile-detail .profile-photo{
        width: 40%
    }
    .profile-page .profile-detail .profile-photo img{
        margin-bottom: 0px;
        max-width: 100%;
        border-radius: 10px;
    }
    .profile-page .profile-detail .profile-photo .button{
        width: 100%;
        margin-top: 12px;
    }
    .profile-page .profile-detail .profile-data{
        width: 55%;
    }    
    .profile-page .profile-detail .profile-data .profile-item{
        margin-bottom: 14px;
    }
    .profile-page .profile-detail .profile-data .profile-item label{
        display: inline-block;
        margin: 0px 10px 0px 0px;
        font-weight: 500;
    }
</style>